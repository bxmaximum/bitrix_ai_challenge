<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Contract\Repository;

interface SlotRepositoryInterface
{
    public function findById(int $id): ?array;

    /** @param int[] $ids */
    public function findByIds(array $ids): array;

    public function findByMasterAndRange(int $masterId, string $from, string $to): array;

    public function getListForAdmin(?int $masterId, ?string $date, int $limit = 1000): array;

    public function setClosed(int $id, bool $closed): bool;

    public function add(int $masterId, string $startsAt, string $endsAt): ?int;
}
