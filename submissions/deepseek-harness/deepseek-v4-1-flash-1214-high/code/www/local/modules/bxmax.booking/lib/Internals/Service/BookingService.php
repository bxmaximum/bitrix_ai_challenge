<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Main\DB\SqlQueryException;
use Bitrix\Main\Error;
use Bitrix\Main\Result;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Internals\Contract\Repository\EntryRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Service\CatalogInterface;

final class BookingService
{
    public function __construct(
        private readonly SlotRepositoryInterface $slots,
        private readonly EntryRepositoryInterface $entries,
        private readonly CatalogInterface $catalog,
        private readonly MailNotificationService $mail,
    ) {
    }

    public function create(
        mixed $slotId,
        mixed $serviceId,
        mixed $name,
        mixed $phone,
        mixed $consent,
    ): Result {
        $result = new Result();

        if (!$this->consentIsGiven($consent)) {
            $result->addError(new Error('Необходимо согласие на обработку персональных данных', 'CONSENT_REQUIRED'));

            return $result;
        }

        $slotId = (int)$slotId;
        $slot = $slotId > 0 ? $this->slots->findById($slotId) : null;
        if ($slot === null) {
            $result->addError(new Error('Слот не найден', 'SLOT_NOT_FOUND'));

            return $result;
        }

        $serviceId = (int)$serviceId;
        $service = $serviceId > 0 ? $this->catalog->getService($serviceId) : null;
        $name = $this->sanitizeName((string)$name);
        $phone = trim((string)$phone);

        if ($service === null) {
            $result->addError(new Error('Выберите услугу', 'VALIDATION', ['field' => 'serviceId']));
        }
        if ($name === '' || mb_strlen($name) > 255) {
            $result->addError(new Error('Укажите имя', 'VALIDATION', ['field' => 'name']));
        }
        if (!$this->phoneIsValid($phone)) {
            $result->addError(new Error('Укажите корректный телефон', 'VALIDATION', ['field' => 'phone']));
        }
        if (!$result->isSuccess()) {
            return $result;
        }

        $startsAt = $this->toDateTime($slot['STARTS_AT']);
        if ($slot['CLOSED'] === 'Y' || $startsAt->getTimestamp() <= time()) {
            $result->addError(new Error('Слот уже занят', 'SLOT_TAKEN'));

            return $result;
        }

        $consentAt = new DateTime();
        try {
            $addResult = $this->entries->add([
                'SLOT_ID' => $slotId,
                'SERVICE_ID' => $serviceId,
                'NAME' => $name,
                'PHONE' => $phone,
                'CONSENT_AT' => $consentAt,
                'CONSENT' => 'Y',
            ]);
        } catch (SqlQueryException $exception) {
            if ($this->isDuplicate($exception)) {
                $result->addError(new Error('Слот уже занят', 'SLOT_TAKEN'));

                return $result;
            }

            error_log('[bxmax.booking] booking save failed: ' . $exception->getMessage());
            $result->addError(new Error('Не удалось сохранить запись', 'VALIDATION'));

            return $result;
        } catch (\Throwable $exception) {
            error_log('[bxmax.booking] booking save exception: ' . $exception->getMessage());
            $result->addError(new Error('Не удалось сохранить запись', 'VALIDATION'));

            return $result;
        }

        if (!$addResult->isSuccess()) {
            $messages = $addResult->getErrorMessages();
            if ($this->listHasDuplicate($messages)) {
                $result->addError(new Error('Слот уже занят', 'SLOT_TAKEN'));

                return $result;
            }

            error_log('[bxmax.booking] booking add errors: ' . implode('; ', $messages));
            $result->addError(new Error('Не удалось сохранить запись', 'VALIDATION'));

            return $result;
        }

        $bookingId = (int)$addResult->getId();
        $master = $this->catalog->getMaster($slot['MASTER_ID']);
        $this->mail->sendNewBooking(
            $bookingId,
            $name,
            $phone,
            (string)$service['name'],
            (string)($master['name'] ?? ''),
            $startsAt,
            $this->toDateTime($slot['ENDS_AT']),
            $consentAt,
        );

        $result->setData(['bookingId' => $bookingId]);

        return $result;
    }

    private function consentIsGiven(mixed $consent): bool
    {
        if (is_bool($consent)) {
            return $consent;
        }
        if (is_int($consent)) {
            return $consent === 1;
        }
        if (is_string($consent)) {
            return in_array(mb_strtolower(trim($consent)), ['1', 'true', 'on', 'yes', 'y', 'да'], true);
        }

        return false;
    }

    private function sanitizeName(string $name): string
    {
        $name = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $name) ?? '';
        $name = preg_replace('/\s+/u', ' ', $name) ?? '';

        return trim($name);
    }

    private function phoneIsValid(string $phone): bool
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        return strlen($digits) >= 10 && strlen($digits) <= 15;
    }

    private function toDateTime(mixed $value): DateTime
    {
        if ($value instanceof DateTime) {
            return $value;
        }

        return new DateTime((string)$value, 'Y-m-d H:i:s');
    }

    private function isDuplicate(SqlQueryException $exception): bool
    {
        $message = $exception->getMessage();

        return str_contains($message, 'Duplicate entry')
            || str_contains($message, '1062')
            || str_contains($message, 'unique');
    }

    private function listHasDuplicate(array $messages): bool
    {
        $text = implode('; ', $messages);

        return str_contains($text, 'Duplicate entry')
            || str_contains($text, '1062')
            || str_contains($text, 'unique');
    }
}
