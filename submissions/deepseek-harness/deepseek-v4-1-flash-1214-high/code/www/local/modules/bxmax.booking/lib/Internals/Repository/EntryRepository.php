<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Repository;

use Bitrix\Main\ORM\Data\AddResult;
use Bitrix\Main\ORM\Data\DeleteResult;
use Bxmax\Booking\Internals\Contract\Repository\EntryRepositoryInterface;
use Bxmax\Booking\Internals\Model\EntryTable;

final class EntryRepository implements EntryRepositoryInterface
{
    private const SELECT = ['ID', 'SLOT_ID', 'SERVICE_ID', 'NAME', 'PHONE', 'CONSENT_AT', 'CONSENT'];

    public function add(array $fields): AddResult
    {
        return EntryTable::add([
            'SLOT_ID' => (int)$fields['SLOT_ID'],
            'SERVICE_ID' => (int)$fields['SERVICE_ID'],
            'NAME' => (string)$fields['NAME'],
            'PHONE' => (string)$fields['PHONE'],
            'CONSENT_AT' => $fields['CONSENT_AT'],
            'CONSENT' => (string)($fields['CONSENT'] ?? 'Y'),
        ]);
    }

    public function delete(int $id): DeleteResult
    {
        return EntryTable::delete($id);
    }

    public function getBySlot(int $slotId): ?array
    {
        $row = EntryTable::query()
            ->setSelect(self::SELECT)
            ->where('SLOT_ID', $slotId)
            ->fetch();

        return $row ? $this->normalizeRow($row) : null;
    }

    public function getTakenSlotIds(array $slotIds): array
    {
        $slotIds = $this->normalizeIds($slotIds);
        if ($slotIds === []) {
            return [];
        }

        $rows = EntryTable::query()
            ->setSelect(['SLOT_ID'])
            ->whereIn('SLOT_ID', $slotIds)
            ->fetchAll();

        return array_map(
            static fn(array $row): int => (int)$row['SLOT_ID'],
            $rows
        );
    }

    public function getList(int $limit = 500, int $offset = 0): array
    {
        $rows = EntryTable::query()
            ->setSelect(self::SELECT)
            ->setOrder(['ID' => 'DESC'])
            ->setLimit(max(1, $limit))
            ->setOffset(max(0, $offset))
            ->fetchAll();

        return array_map([$this, 'normalizeRow'], $rows);
    }

    private function normalizeRow(array $row): array
    {
        return [
            'ID' => (int)$row['ID'],
            'SLOT_ID' => (int)$row['SLOT_ID'],
            'SERVICE_ID' => (int)$row['SERVICE_ID'],
            'NAME' => (string)$row['NAME'],
            'PHONE' => (string)$row['PHONE'],
            'CONSENT_AT' => $row['CONSENT_AT'],
            'CONSENT' => (string)($row['CONSENT'] ?? 'Y'),
        ];
    }

    /** @param array<int, mixed> $ids */
    private function normalizeIds(array $ids): array
    {
        $result = [];
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id > 0) {
                $result[$id] = $id;
            }
        }

        return array_values($result);
    }
}
