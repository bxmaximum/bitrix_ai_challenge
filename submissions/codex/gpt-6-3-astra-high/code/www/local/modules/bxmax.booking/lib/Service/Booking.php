<?php
declare(strict_types=1);

namespace Bxmax\Booking\Service;

use Bitrix\Main\DB\DuplicateEntryException;
use Bitrix\Main\{Result, Error};
use Bitrix\Main\Mail\Event;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Repository\{Catalog, Schedule};

final class Booking
{
    public const EVENT = 'BXMAX_BOOKING_NEW';

    public function __construct(
        private readonly Schedule $schedule = new Schedule(),
        private readonly Catalog $catalog = new Catalog(),
    ) {}

    private function error(string $code): Result
    {
        $messages = [
            'VALIDATION' => 'Проверьте услугу, имя и номер телефона.',
            'MASTER_NOT_FOUND' => 'Выберите действующего мастера.',
            'SLOT_NOT_FOUND' => 'Этого времени нет в расписании.',
            'SLOT_TAKEN' => 'Время уже недоступно. Выберите другой час.',
            'CONSENT_REQUIRED' => 'Подтвердите согласие на обработку данных.',
            'UNAVAILABLE' => 'Не удалось завершить операцию. Попробуйте ещё раз.',
        ];
        return (new Result())->addError(new Error($messages[$code], $code));
    }

    private function id(mixed $value): int
    {
        return (int)filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    }

    public function week(mixed $masterId, mixed $weekStart): Result
    {
        $id = $this->id($masterId);
        if (!isset($this->catalog->items('masters')[$id])) {
            return $this->error('MASTER_NOT_FOUND');
        }
        if (!is_string($weekStart) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $weekStart, $parts)
            || !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
            return $this->error('VALIDATION');
        }
        $from = new DateTime($weekStart, '!Y-m-d');
        if ($from->format('Y-m-d') !== $weekStart || $from->format('N') !== '1') {
            return $this->error('VALIDATION');
        }
        $slots = [];
        foreach ($this->schedule->period($id, $from, (clone $from)->add('7 days')) as $row) {
            $taken = $row['RESERVED'] || $row['CLOSED'] === 'Y' || $row['STARTS_AT']->getTimestamp() <= time();
            $slots[] = [
                'id' => (int)$row['ID'], 'startsAt' => $row['STARTS_AT']->format(DATE_ATOM),
                'endsAt' => $row['ENDS_AT']->format(DATE_ATOM), 'status' => $taken ? 'taken' : 'free',
            ];
        }
        return (new Result())->setData(['slots' => $slots]);
    }

    public function create(array $input): Result
    {
        if (!in_array($input['consent'] ?? null, [true, 1, '1', 'true', 'Y', 'on'], true)) {
            return $this->error('CONSENT_REQUIRED');
        }
        $name = is_string($input['name'] ?? null) ? trim($input['name']) : '';
        $phone = is_string($input['phone'] ?? null) ? trim($input['phone']) : '';
        $digits = preg_replace('/\D+/', '', $phone);
        $slotId = $this->id($input['slotId'] ?? null);
        $serviceId = $this->id($input['serviceId'] ?? null);
        if (!$slotId) {
            return $this->error('SLOT_NOT_FOUND');
        }
        if (!preg_match("/^[\p{L}][\p{L}\p{M} ’'-]{1,99}$/uD", $name)
            || !preg_match('/^\+?[0-9 ()-]{10,23}$/D', $phone)
            || !preg_match('/^(?:[78])?\d{10}$/D', $digits)) {
            return $this->error('VALIDATION');
        }
        $phone = '+7' . substr($digits, -10);
        try {
            $service = $this->catalog->items('services')[$serviceId] ?? null;
            if (!$service) {
                return $this->error('VALIDATION');
            }
            $masters = $this->catalog->items('masters');
            return $this->schedule->transaction(function () use ($masters, $slotId, $serviceId, $service, $name, $phone) {
                $slot = $this->schedule->lock($slotId);
                $master = $masters[$slot['MASTER_ID'] ?? 0] ?? null;
                if (!$master) {
                    return $this->error('SLOT_NOT_FOUND');
                }
                if ($slot['CLOSED'] === 'Y' || $slot['RESERVED'] || $slot['STARTS_AT']->getTimestamp() <= time()) {
                    return $this->error('SLOT_TAKEN');
                }
                $id = $this->schedule->reserve([
                    'SLOT_ID' => $slotId, 'SERVICE_ID' => $serviceId,
                    'NAME' => $name, 'PHONE' => $phone, 'CONSENT_AT' => new DateTime(),
                ]);
                $mail = Event::send([
                    'EVENT_NAME' => self::EVENT, 'LID' => 's1', 'DUPLICATE' => 'N',
                    'C_FIELDS' => [
                        'BOOKING_ID' => $id, 'CLIENT' => $name, 'PHONE' => $phone,
                        'MASTER' => $master['NAME'], 'SERVICE' => $service['NAME'],
                        'START' => $slot['STARTS_AT']->format('d.m.Y H:i'),
                    ],
                ]);
                if (!$mail->isSuccess()) {
                    throw new \RuntimeException('Ошибка очереди');
                }
                return (new Result())->setData(['bookingId' => $id]);
            });
        } catch (DuplicateEntryException) {
            return $this->error('SLOT_TAKEN');
        } catch (\Throwable $e) {
            error_log('bxmax.booking create: ' . $e::class . ' at ' . basename($e->getFile()) . ':' . $e->getLine());
            return $this->error('UNAVAILABLE');
        }
    }
}
