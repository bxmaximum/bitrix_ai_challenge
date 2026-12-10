<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Repository;

use Bitrix\Main\Application;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Model\SlotTable;

final class SlotRepository implements SlotRepositoryInterface
{
    public function findByMasterAndPeriod(int $masterId, DateTime $from, DateTime $to): array
    {
        $rows = SlotTable::query()
            ->setSelect([
                'ID',
                'MASTER_ID',
                'STARTS_AT',
                'ENDS_AT',
                'IS_CLOSED',
                'ENTRY_ID' => 'ENTRY.ID',
            ])
            ->where('MASTER_ID', $masterId)
            ->where('STARTS_AT', '>=', $from)
            ->where('STARTS_AT', '<', $to)
            ->setOrder(['STARTS_AT' => 'ASC', 'ID' => 'ASC'])
            ->fetchAll();

        $slots = [];
        foreach ($rows as $row)
        {
            $slots[] = [
                'id' => (int)$row['ID'],
                'masterId' => (int)$row['MASTER_ID'],
                'startsAt' => $row['STARTS_AT'] instanceof DateTime ? $row['STARTS_AT'] : new DateTime((string)$row['STARTS_AT'], 'Y-m-d H:i:s'),
                'endsAt' => $row['ENDS_AT'] instanceof DateTime ? $row['ENDS_AT'] : new DateTime((string)$row['ENDS_AT'], 'Y-m-d H:i:s'),
                'isClosed' => ((string)$row['IS_CLOSED']) === 'Y',
                'entryId' => $row['ENTRY_ID'] !== null ? (int)$row['ENTRY_ID'] : null,
            ];
        }

        return $slots;
    }

    public function findById(int $slotId): ?array
    {
        if ($slotId <= 0)
        {
            return null;
        }

        $row = SlotTable::query()
            ->setSelect(['ID', 'MASTER_ID', 'STARTS_AT', 'ENDS_AT', 'IS_CLOSED'])
            ->where('ID', $slotId)
            ->fetch();

        if (!is_array($row))
        {
            return null;
        }

        return [
            'id' => (int)$row['ID'],
            'masterId' => (int)$row['MASTER_ID'],
            'startsAt' => $row['STARTS_AT'] instanceof DateTime ? $row['STARTS_AT'] : new DateTime((string)$row['STARTS_AT'], 'Y-m-d H:i:s'),
            'endsAt' => $row['ENDS_AT'] instanceof DateTime ? $row['ENDS_AT'] : new DateTime((string)$row['ENDS_AT'], 'Y-m-d H:i:s'),
            'isClosed' => ((string)$row['IS_CLOSED']) === 'Y',
        ];
    }

    public function lockByIdForUpdate(int $slotId): ?array
    {
        if ($slotId <= 0)
        {
            return null;
        }

        $connection = Application::getConnection();
        $table = SlotTable::getTableName();
        $row = $connection->query(
            sprintf(
                'SELECT ID, MASTER_ID, STARTS_AT, ENDS_AT, IS_CLOSED FROM %s WHERE ID = %d FOR UPDATE',
                $table,
                $slotId
            )
        )->fetch();

        if (!is_array($row))
        {
            return null;
        }

        return [
            'id' => (int)$row['ID'],
            'masterId' => (int)$row['MASTER_ID'],
            'startsAt' => $row['STARTS_AT'] instanceof DateTime ? $row['STARTS_AT'] : new DateTime((string)$row['STARTS_AT'], 'Y-m-d H:i:s'),
            'endsAt' => $row['ENDS_AT'] instanceof DateTime ? $row['ENDS_AT'] : new DateTime((string)$row['ENDS_AT'], 'Y-m-d H:i:s'),
            'isClosed' => ((string)$row['IS_CLOSED']) === 'Y',
        ];
    }

    public function setClosed(int $slotId, bool $closed): bool
    {
        if ($slotId <= 0)
        {
            return false;
        }

        $result = SlotTable::update($slotId, [
            'IS_CLOSED' => $closed ? 'Y' : 'N',
        ]);

        return $result->isSuccess();
    }

    public function ensureSlot(int $masterId, DateTime $startsAt, DateTime $endsAt): bool
    {
        $existing = SlotTable::query()
            ->setSelect(['ID'])
            ->where('MASTER_ID', $masterId)
            ->where('STARTS_AT', $startsAt)
            ->setLimit(1)
            ->fetch();

        if (is_array($existing))
        {
            return false;
        }

        $result = SlotTable::add([
            'MASTER_ID' => $masterId,
            'STARTS_AT' => $startsAt,
            'ENDS_AT' => $endsAt,
            'IS_CLOSED' => 'N',
        ]);

        return $result->isSuccess();
    }
}
