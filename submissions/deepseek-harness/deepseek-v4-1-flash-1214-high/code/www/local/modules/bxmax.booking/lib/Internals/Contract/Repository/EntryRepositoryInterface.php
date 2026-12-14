<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Contract\Repository;

use Bitrix\Main\ORM\Data\AddResult;
use Bitrix\Main\ORM\Data\DeleteResult;

interface EntryRepositoryInterface
{
    public function add(array $fields): AddResult;

    public function delete(int $id): DeleteResult;

    public function getBySlot(int $slotId): ?array;

    /** @param int[] $slotIds */
    public function getTakenSlotIds(array $slotIds): array;

    public function getList(int $limit = 500, int $offset = 0): array;
}
