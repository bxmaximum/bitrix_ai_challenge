<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Main\Error;
use Bitrix\Main\Result;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Internals\Contract\Repository\EntryRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Service\CatalogInterface;

final class SlotService
{
    public function __construct(
        private readonly SlotRepositoryInterface $slots,
        private readonly EntryRepositoryInterface $entries,
        private readonly CatalogInterface $catalog,
        private readonly ScheduleService $schedule,
    ) {
    }

    public function getForWeek(mixed $masterId, mixed $weekStart): Result
    {
        $result = new Result();
        $masterId = (int)$masterId;
        $master = $masterId > 0 ? $this->catalog->getMaster($masterId) : null;
        if ($master === null) {
            $result->addError(new Error('Мастер не найден', 'MASTER_NOT_FOUND'));

            return $result;
        }

        $this->schedule->ensureUpcoming($masterId);

        $week = $this->normalizeWeekStart((string)$weekStart);
        $from = $week->format('Y-m-d') . ' 00:00:00';
        $to = $week->modify('+7 days')->format('Y-m-d') . ' 00:00:00';

        $rows = $this->slots->findByMasterAndRange($masterId, $from, $to);
        $slotIds = array_map(static fn(array $row): int => $row['ID'], $rows);
        $taken = array_flip($this->entries->getTakenSlotIds($slotIds));
        $now = time();
        $slots = [];

        foreach ($rows as $row) {
            $startsAt = $this->toDateTime($row['STARTS_AT']);
            $endsAt = $this->toDateTime($row['ENDS_AT']);
            $isTaken = $row['CLOSED'] === 'Y'
                || isset($taken[$row['ID']])
                || $startsAt->getTimestamp() <= $now;

            $slots[] = [
                'id' => $row['ID'],
                'startsAt' => $startsAt->format('c'),
                'endsAt' => $endsAt->format('c'),
                'status' => $isTaken ? 'taken' : 'free',
            ];
        }

        $result->setData(['slots' => $slots]);

        return $result;
    }

    private function normalizeWeekStart(string $value): \DateTimeImmutable
    {
        $timezone = new \DateTimeZone(date_default_timezone_get());
        $date = null;
        if ($value !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone);
        }

        if (!$date instanceof \DateTimeImmutable) {
            $date = new \DateTimeImmutable('today', $timezone);
        }

        $weekday = (int)$date->format('N');

        return $date->modify('-' . ($weekday - 1) . ' days');
    }

    private function toDateTime(mixed $value): DateTime
    {
        if ($value instanceof DateTime) {
            return $value;
        }

        return new DateTime((string)$value, 'Y-m-d H:i:s');
    }
}
