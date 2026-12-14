<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Main\Config\Option;
use Bitrix\Main\DB\SqlQueryException;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Service\CatalogInterface;

final class ScheduleService
{
    public function __construct(
        private readonly SlotRepositoryInterface $slots,
        private readonly CatalogInterface $catalog,
    ) {
    }

    /**
     * Creates missing slots for the configured upcoming period for one master
     * or for every master from the masters iblock.
     */
    public function ensureUpcoming(?int $masterId = null): void
    {
        $masters = $this->catalog->getMasters();
        if ($masterId !== null) {
            $masters = array_values(array_filter(
                $masters,
                static fn(array $master): bool => $master['id'] === $masterId
            ));
        }

        if ($masters === []) {
            return;
        }

        $days = max(1, (int)Option::get('bxmax.booking', 'schedule_days', '14'));
        $dayStart = $this->parseTime((string)Option::get('bxmax.booking', 'day_start', '10:00'), 600);
        $dayEnd = $this->parseTime((string)Option::get('bxmax.booking', 'day_end', '20:00'), 1200);
        $step = max(15, (int)Option::get('bxmax.booking', 'slot_step', '60'));
        $today = new \DateTimeImmutable('today');
        $periodStart = $today->format('Y-m-d') . ' 00:00:00';
        $periodEnd = $today->modify('+' . $days . ' days')->format('Y-m-d') . ' 00:00:00';

        foreach ($masters as $master) {
            $existing = [];
            foreach ($this->slots->findByMasterAndRange($master['id'], $periodStart, $periodEnd) as $slot) {
                $existing[$this->key($slot['STARTS_AT'])] = true;
            }

            for ($dayOffset = 0; $dayOffset < $days; $dayOffset++) {
                $date = $today->modify('+' . $dayOffset . ' days')->format('Y-m-d');
                for ($minutes = $dayStart; $minutes + $step <= $dayEnd; $minutes += $step) {
                    $startsAt = sprintf('%s %02d:%02d:00', $date, intdiv($minutes, 60), $minutes % 60);
                    $endsMinutes = $minutes + $step;
                    $endsAt = sprintf('%s %02d:%02d:00', $date, intdiv($endsMinutes, 60), $endsMinutes % 60);
                    if (isset($existing[substr($startsAt, 0, 16)])) {
                        continue;
                    }

                    try {
                        $this->slots->add($master['id'], $startsAt, $endsAt);
                    } catch (SqlQueryException $exception) {
                        // The unique (MASTER_ID, STARTS_AT) index protects against a parallel run.
                        if (!$this->isDuplicate($exception)) {
                            throw $exception;
                        }
                    }
                }
            }
        }
    }

    private function parseTime(string $value, int $fallback): int
    {
        if (!preg_match('/^(\d{1,2}):(\d{2})$/', trim($value), $matches)) {
            return $fallback;
        }

        $hours = (int)$matches[1];
        $minutes = (int)$matches[2];
        if ($hours > 23 || $minutes > 59) {
            return $fallback;
        }

        return $hours * 60 + $minutes;
    }

    private function key(mixed $value): string
    {
        if ($value instanceof \Bitrix\Main\Type\DateTime) {
            return $value->format('Y-m-d H:i');
        }

        return substr((string)$value, 0, 16);
    }

    private function isDuplicate(SqlQueryException $exception): bool
    {
        $message = $exception->getMessage();

        return str_contains($message, 'Duplicate entry')
            || str_contains($message, '1062')
            || str_contains($message, 'unique');
    }
}
