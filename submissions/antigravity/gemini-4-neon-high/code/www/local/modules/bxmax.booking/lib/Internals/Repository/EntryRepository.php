<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Repository;

use Bitrix\Main\DB\SqlQueryException;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Internals\Contract\Repository\EntryRepositoryInterface;
use Bxmax\Booking\Internals\Exception\SlotAlreadyTakenException;
use Bxmax\Booking\Internals\Model\EntryTable;

final class EntryRepository implements EntryRepositoryInterface
{
    public function create(
        int $slotId,
        int $serviceId,
        string $name,
        string $phone,
        DateTime $consentAt,
    ): int {
        try
        {
            $result = EntryTable::add([
                'SLOT_ID' => $slotId,
                'SERVICE_ID' => $serviceId,
                'NAME' => $name,
                'PHONE' => $phone,
                'CONSENT_AT' => $consentAt,
                'CREATED_AT' => new DateTime(),
            ]);
        }
        catch (SqlQueryException $exception)
        {
            if ($this->isDuplicateKeyException($exception))
            {
                throw new SlotAlreadyTakenException('Slot is already booked', 0, $exception);
            }

            throw $exception;
        }

        if (!$result->isSuccess())
        {
            throw new \RuntimeException(implode('; ', $result->getErrorMessages()));
        }

        return (int)$result->getId();
    }

    public function delete(int $entryId): bool
    {
        if ($entryId <= 0)
        {
            return false;
        }

        return EntryTable::delete($entryId)->isSuccess();
    }

    private function isDuplicateKeyException(SqlQueryException $exception): bool
    {
        $message = $exception->getMessage() . ' ' . $exception->getDatabaseMessage();

        return str_contains($message, '(1062)')
            || str_contains($message, 'Duplicate entry')
            || str_contains($message, 'ux_bxmax_booking_entry_slot')
            || str_contains($message, '23000')
            || str_contains($message, '23505');
    }
}
