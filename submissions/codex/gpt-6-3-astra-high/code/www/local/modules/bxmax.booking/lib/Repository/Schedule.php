<?php
declare(strict_types=1);

namespace Bxmax\Booking\Repository;

use Bitrix\Main\Application;
use Bitrix\Main\DB\DuplicateEntryException;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Model\{EntryTable, SlotTable};

final class Schedule
{
    public function period(int $master, DateTime $from, DateTime $to): array
    {
        return SlotTable::getList([
            'select' => ['ID', 'STARTS_AT', 'ENDS_AT', 'CLOSED', 'RESERVED' => 'ENTRY.ID'],
            'filter' => ['=MASTER_ID' => $master, '>=STARTS_AT' => $from, '<STARTS_AT' => $to],
            'order' => ['STARTS_AT' => 'ASC'],
        ])->fetchAll();
    }

    public function ensureDayRange(int $master, DateTime $today): void
    {
        $exists = array_column($this->period($master, $today, (clone $today)->add('14 days')), 'STARTS_AT');
        $seen = [];
        foreach ($exists as $time) {
            $seen[$time->getTimestamp()] = true;
        }
        for ($day = 0; $day < 14; ++$day) {
            for ($hour = 10; $hour < 20; ++$hour) {
                $start = (clone $today)->add("$day days")->setTime($hour, 0);
                if (isset($seen[$start->getTimestamp()])) {
                    continue;
                }
                try {
                    $result = SlotTable::add([
                        'MASTER_ID' => $master, 'STARTS_AT' => $start,
                        'ENDS_AT' => (clone $start)->add('1 hour'), 'CLOSED' => 'N',
                    ]);
                    if (!$result->isSuccess()) {
                        throw new \RuntimeException('Не удалось создать расписание');
                    }
                } catch (DuplicateEntryException) {
                    // A concurrent deployment or agent already inserted this hour.
                }
            }
        }
    }

    public function transaction(callable $operation): mixed
    {
        $db = Application::getConnection();
        $db->startTransaction();
        try {
            $result = $operation();
            $db->commitTransaction();
            return $result;
        } catch (\Throwable $e) {
            $db->rollbackTransaction();
            throw $e;
        }
    }

    public function lock(int $id): ?array
    {
        // Serialize admin changes and bookings. ORM has no SELECT FOR UPDATE.
        $db = Application::getConnection();
        if (!$db->query('SELECT ID FROM bxmax_booking_slot WHERE ID = ' . $id . ' FOR UPDATE')->fetch()) {
            return null;
        }
        return SlotTable::getRow([
            'select' => ['*', 'RESERVED' => 'ENTRY.ID'], 'filter' => ['=ID' => $id],
        ]);
    }

    public function reserve(array $fields): int
    {
        $added = EntryTable::add($fields);
        if (!$added->isSuccess()) {
            throw new \RuntimeException('Ошибка сохранения');
        }
        return (int)$added->getId();
    }

    public function change(int $id, string $action): bool
    {
        if ($action === 'delete') {
            return EntryTable::delete($id)->isSuccess();
        }
        $row = $this->lock($id);
        return $row && !$row['RESERVED'] && SlotTable::update($id, [
            'CLOSED' => $action === 'close' ? 'Y' : 'N',
        ])->isSuccess();
    }
}
