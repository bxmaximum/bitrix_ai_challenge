<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Contract\Repository;

use Bitrix\Main\Type\DateTime;

interface SlotRepositoryInterface
{
    /**
     * @return list<array{
     *     id: int,
     *     masterId: int,
     *     startsAt: DateTime,
     *     endsAt: DateTime,
     *     isClosed: bool,
     *     entryId: int|null
     * }>
     */
    public function findByMasterAndPeriod(int $masterId, DateTime $from, DateTime $to): array;

    /**
     * @return array{
     *     id: int,
     *     masterId: int,
     *     startsAt: DateTime,
     *     endsAt: DateTime,
     *     isClosed: bool
     * }|null
     */
    public function findById(int $slotId): ?array;

    /**
     * Locks slot row for update inside an active DB transaction.
     *
     * @return array{
     *     id: int,
     *     masterId: int,
     *     startsAt: DateTime,
     *     endsAt: DateTime,
     *     isClosed: bool
     * }|null
     */
    public function lockByIdForUpdate(int $slotId): ?array;

    public function setClosed(int $slotId, bool $closed): bool;

    public function ensureSlot(int $masterId, DateTime $startsAt, DateTime $endsAt): bool;
}
