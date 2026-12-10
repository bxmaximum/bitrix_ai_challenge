<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Repository;

use Bitrix\Iblock\Iblock;
use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Loader;
use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;

final class IblockCatalogRepository implements CatalogRepositoryInterface
{
    public const SERVICES_IBLOCK_CODE = 'services';
    public const MASTERS_IBLOCK_CODE = 'masters';

    /** @var array<string, int|null> */
    private array $iblockIds = [];

    public function getActiveServices(): array
    {
        $entityClass = $this->resolveEntityClass(self::SERVICES_IBLOCK_CODE);
        if ($entityClass === null)
        {
            return [];
        }

        $rows = $entityClass::query()
            ->setSelect([
                'ID',
                'NAME',
                'PREVIEW_TEXT',
                'SORT',
                'PRICE_VAL' => 'PRICE.VALUE',
                'DURATION_VAL' => 'DURATION.VALUE',
                'CATEGORY_VAL' => 'CATEGORY.VALUE',
                'BADGE_VAL' => 'BADGE.VALUE',
            ])
            ->where('ACTIVE', 'Y')
            ->setOrder(['SORT' => 'ASC', 'ID' => 'ASC'])
            ->fetchAll();

        $result = [];
        foreach ($rows as $row)
        {
            $result[] = $this->mapServiceRow($row);
        }

        return $result;
    }

    public function findActiveServiceById(int $serviceId): ?array
    {
        if ($serviceId <= 0)
        {
            return null;
        }

        $entityClass = $this->resolveEntityClass(self::SERVICES_IBLOCK_CODE);
        if ($entityClass === null)
        {
            return null;
        }

        $row = $entityClass::query()
            ->setSelect([
                'ID',
                'NAME',
                'PREVIEW_TEXT',
                'SORT',
                'PRICE_VAL' => 'PRICE.VALUE',
                'DURATION_VAL' => 'DURATION.VALUE',
                'CATEGORY_VAL' => 'CATEGORY.VALUE',
                'BADGE_VAL' => 'BADGE.VALUE',
            ])
            ->where('ID', $serviceId)
            ->where('ACTIVE', 'Y')
            ->fetch();

        return is_array($row) ? $this->mapServiceRow($row) : null;
    }

    public function getActiveMasters(): array
    {
        $entityClass = $this->resolveEntityClass(self::MASTERS_IBLOCK_CODE);
        if ($entityClass === null)
        {
            return [];
        }

        $rows = $entityClass::query()
            ->setSelect([
                'ID',
                'NAME',
                'PREVIEW_TEXT',
                'PREVIEW_PICTURE',
                'SORT',
                'SPEC_VAL' => 'SPECIALIZATION.VALUE',
                'EXP_VAL' => 'EXPERIENCE.VALUE',
            ])
            ->where('ACTIVE', 'Y')
            ->setOrder(['SORT' => 'ASC', 'ID' => 'ASC'])
            ->fetchAll();

        $result = [];
        foreach ($rows as $row)
        {
            $result[] = $this->mapMasterRow($row);
        }

        return $result;
    }

    public function findActiveMasterById(int $masterId): ?array
    {
        if ($masterId <= 0)
        {
            return null;
        }

        $entityClass = $this->resolveEntityClass(self::MASTERS_IBLOCK_CODE);
        if ($entityClass === null)
        {
            return null;
        }

        $row = $entityClass::query()
            ->setSelect([
                'ID',
                'NAME',
                'PREVIEW_TEXT',
                'PREVIEW_PICTURE',
                'SORT',
                'SPEC_VAL' => 'SPECIALIZATION.VALUE',
                'EXP_VAL' => 'EXPERIENCE.VALUE',
            ])
            ->where('ID', $masterId)
            ->where('ACTIVE', 'Y')
            ->fetch();

        return is_array($row) ? $this->mapMasterRow($row) : null;
    }

    public function getMastersMap(): array
    {
        $map = [];
        foreach ($this->getActiveMasters() as $master)
        {
            $map[$master['id']] = $master['name'];
        }

        return $map;
    }

    public function getServicesMap(): array
    {
        $map = [];
        foreach ($this->getActiveServices() as $service)
        {
            $map[$service['id']] = $service['name'];
        }

        return $map;
    }

    /**
     * @return class-string<\Bitrix\Main\ORM\Data\DataManager>|null
     */
    private function resolveEntityClass(string $iblockCode): ?string
    {
        if (!Loader::includeModule('iblock'))
        {
            return null;
        }

        $iblockId = $this->getIblockIdByCode($iblockCode);
        if ($iblockId === null)
        {
            return null;
        }

        $iblock = Iblock::wakeUp($iblockId);
        $dataClass = $iblock?->getEntityDataClass();

        return is_string($dataClass) && $dataClass !== '' ? $dataClass : null;
    }

    private function getIblockIdByCode(string $code): ?int
    {
        if (array_key_exists($code, $this->iblockIds))
        {
            return $this->iblockIds[$code];
        }

        $row = IblockTable::query()
            ->setSelect(['ID'])
            ->where('CODE', $code)
            ->where('ACTIVE', 'Y')
            ->setLimit(1)
            ->fetch();

        $this->iblockIds[$code] = is_array($row) ? (int)$row['ID'] : null;

        return $this->iblockIds[$code];
    }

    /**
     * @param array<string, mixed> $row
     * @return array{
     *     id: int,
     *     name: string,
     *     description: string,
     *     price: int,
     *     duration: int,
     *     category: string,
     *     badge: string,
     *     sort: int
     * }
     */
    private function mapServiceRow(array $row): array
    {
        return [
            'id' => (int)$row['ID'],
            'name' => (string)$row['NAME'],
            'description' => trim((string)($row['PREVIEW_TEXT'] ?? '')),
            'price' => (int)($row['PRICE_VAL'] ?? 0),
            'duration' => (int)($row['DURATION_VAL'] ?? 60),
            'category' => trim((string)($row['CATEGORY_VAL'] ?? '')),
            'badge' => trim((string)($row['BADGE_VAL'] ?? '')),
            'sort' => (int)($row['SORT'] ?? 500),
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array{
     *     id: int,
     *     name: string,
     *     description: string,
     *     specialization: string,
     *     experience: string,
     *     photo: string,
     *     sort: int
     * }
     */
    private function mapMasterRow(array $row): array
    {
        $pictureId = (int)($row['PREVIEW_PICTURE'] ?? 0);
        $photoPath = '';
        if ($pictureId > 0)
        {
            $path = \CFile::GetPath($pictureId);
            if (is_string($path))
            {
                $photoPath = $path;
            }
        }

        return [
            'id' => (int)$row['ID'],
            'name' => (string)$row['NAME'],
            'description' => trim((string)($row['PREVIEW_TEXT'] ?? '')),
            'specialization' => trim((string)($row['SPEC_VAL'] ?? '')),
            'experience' => trim((string)($row['EXP_VAL'] ?? '')),
            'photo' => $photoPath,
            'sort' => (int)($row['SORT'] ?? 500),
        ];
    }
}
