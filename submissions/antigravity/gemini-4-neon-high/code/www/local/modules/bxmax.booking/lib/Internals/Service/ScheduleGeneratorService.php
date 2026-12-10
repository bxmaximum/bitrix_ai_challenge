<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;

final class ScheduleGeneratorService
{
    public function __construct(
        private readonly CatalogRepositoryInterface $catalogRepository,
        private readonly SlotRepositoryInterface $slotRepository,
    ) {
    }

    /**
     * Generates slots for all active masters for the next $days days,
     * daily from $startHour:00 to $endHour:00 with $stepMinutes step (idempotent).
     *
     * @return int Number of newly created slots.
     */
    public function generateForAllMasters(
        ?int $days = null,
        ?int $startHour = null,
        ?int $endHour = null,
        ?int $stepMinutes = null,
    ): int {
        $days ??= max(1, (int)Option::get('bxmax.booking', 'schedule_days', '14'));
        $startHour ??= (int)Option::get('bxmax.booking', 'work_hour_start', '10');
        $endHour ??= (int)Option::get('bxmax.booking', 'work_hour_end', '20');
        $stepMinutes ??= max(15, (int)Option::get('bxmax.booking', 'slot_step_minutes', '60'));

        $masters = $this->catalogRepository->getActiveMasters();
        if ($masters === [])
        {
            return 0;
        }

        $tz = new \DateTimeZone(date_default_timezone_get() ?: 'Europe/Moscow');
        $today = new \DateTimeImmutable('today', $tz);
        $created = 0;

        foreach ($masters as $master)
        {
            $masterId = $master['id'];
            for ($dayOffset = 0; $dayOffset < $days; $dayOffset++)
            {
                $day = $today->modify(sprintf('+%d days', $dayOffset));
                $cursor = $day->setTime($startHour, 0, 0);
                $dayEnd = $day->setTime($endHour, 0, 0);

                while ($cursor < $dayEnd)
                {
                    $next = $cursor->modify(sprintf('+%d minutes', $stepMinutes));
                    if ($next > $dayEnd)
                    {
                        break;
                    }

                    $startsAt = DateTime::createFromPhp(\DateTime::createFromImmutable($cursor));
                    $endsAt = DateTime::createFromPhp(\DateTime::createFromImmutable($next));

                    if ($this->slotRepository->ensureSlot($masterId, $startsAt, $endsAt))
                    {
                        $created++;
                    }

                    $cursor = $next;
                }
            }
        }

        return $created;
    }
}
