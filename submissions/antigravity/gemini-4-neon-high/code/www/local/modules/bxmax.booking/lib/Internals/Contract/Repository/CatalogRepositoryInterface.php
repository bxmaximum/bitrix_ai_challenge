<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Contract\Repository;

interface CatalogRepositoryInterface
{
    /**
     * @return list<array{
     *     id: int,
     *     name: string,
     *     description: string,
     *     price: int,
     *     duration: int,
     *     category: string,
     *     badge: string,
     *     sort: int
     * }>
     */
    public function getActiveServices(): array;

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     description: string,
     *     price: int,
     *     duration: int,
     *     category: string,
     *     badge: string,
     *     sort: int
     * }|null
     */
    public function findActiveServiceById(int $serviceId): ?array;

    /**
     * @return list<array{
     *     id: int,
     *     name: string,
     *     description: string,
     *     specialization: string,
     *     experience: string,
     *     photo: string,
     *     sort: int
     * }>
     */
    public function getActiveMasters(): array;

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     description: string,
     *     specialization: string,
     *     experience: string,
     *     photo: string,
     *     sort: int
     * }|null
     */
    public function findActiveMasterById(int $masterId): ?array;

    /**
     * @return array<int, string> Map of element ID => Name
     */
    public function getMastersMap(): array;

    /**
     * @return array<int, string> Map of element ID => Name
     */
    public function getServicesMap(): array;
}
