<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Contract\Service;

interface CatalogInterface
{
    public function getServices(): array;

    public function getMasters(): array;

    public function getService(int $id): ?array;

    public function getMaster(int $id): ?array;
}
