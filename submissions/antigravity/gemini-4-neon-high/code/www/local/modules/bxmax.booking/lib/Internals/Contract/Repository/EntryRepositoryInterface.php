<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Contract\Repository;

use Bitrix\Main\Type\DateTime;

interface EntryRepositoryInterface
{
    /**
     * Inserts a booking entry. Throws \Bxmax\Booking\Internals\Exception\SlotAlreadyTakenException
     * when DB unique constraint ux_bxmax_booking_entry_slot is violated.
     */
    public function create(
        int $slotId,
        int $serviceId,
        string $name,
        string $phone,
        DateTime $consentAt,
    ): int;

    public function delete(int $entryId): bool;
}
