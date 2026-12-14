<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Repository;

use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Model\SlotTable;

final class SlotRepository implements SlotRepositoryInterface
{
    private const SELECT = ['ID', 'MASTER_ID', 'STARTS_AT', 'ENDS_AT', 'CLOSED'];

    public function findById(int $id): ?array
    {
        $row = SlotTable::query()
            ->setSelect(self::SELECT)
            ->where('ID', $id)
            ->fetch();

        return $row ? $this->normalizeRow($row) : null;
    }

    public function findByIds(array $ids): array
    {
        $ids = $this->normalizeIds($ids);
        if ($ids === []) {
            return [];
        }

        $rows = SlotTable::query()
            ->setSelect(self::SELECT)
            ->whereIn('ID', $ids)
            ->fetchAll();

        return array_map([$this, 'normalizeRow'], $rows);
    }

    public function findByMasterAndRange(int $masterId, string $from, string $to): array
    {
        $rows = SlotTable::query()
            ->setSelect(self::SELECT)
            ->where('MASTER_ID', $masterId)
            ->where('STARTS_AT', '>=', $this->toDate($from))
            ->where('STARTS_AT', '<', $this->toDate($to))
            ->setOrder(['STARTS_AT' => 'ASC', 'ID' => 'ASC'])
            ->fetchAll();

        return array_map([$this, 'normalizeRow'], $rows);
    }

    public function getListForAdmin(?int $masterId, ?string $date, int $limit = 1000): array
    {
        $query = SlotTable::query()
            ->setSelect(self::SELECT)
            ->setOrder(['STARTS_AT' => 'ASC', 'ID' => 'ASC'])
            ->setLimit($limit);

        if ($masterId !== null && $masterId > 0) {
            $query->where('MASTER_ID', $masterId);
        }

        if ($date !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $day = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if ($day !== false) {
                $query
                    ->where('STARTS_AT', '>=', $this->toDate($day->format('Y-m-d') . ' 00:00:00'))
                    ->where('STARTS_AT', '<', $this->toDate($day->modify('+1 day')->format('Y-m-d') . ' 00:00:00'));
            }
        }

        return array_map([$this, 'normalizeRow'], $query->fetchAll());
    }

    public function setClosed(int $id, bool $closed): bool
    {
        $result = SlotTable::update($id, ['CLOSED' => $closed ? 'Y' : 'N']);

        return $result->isSuccess();
    }

    public function add(int $masterId, string $startsAt, string $endsAt): ?int
    {
        $result = SlotTable::add([
            'MASTER_ID' => $masterId,
            'STARTS_AT' => $this->toDate($startsAt),
            'ENDS_AT' => $this->toDate($endsAt),
            'CLOSED' => 'N',
        ]);

        return $result->isSuccess() ? (int)$result->getId() : null;
    }

    private function toDate(string $value): DateTime
    {
        return new DateTime($value, 'Y-m-d H:i:s');
    }

    private function normalizeRow(array $row): array
    {
        return [
            'ID' => (int)$row['ID'],
            'MASTER_ID' => (int)$row['MASTER_ID'],
            'STARTS_AT' => $row['STARTS_AT'],
            'ENDS_AT' => $row['ENDS_AT'],
            'CLOSED' => (string)($row['CLOSED'] ?? 'N'),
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
