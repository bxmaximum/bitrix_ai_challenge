<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Loader;
use Bxmax\Booking\Internals\Contract\Service\CatalogInterface;

final class IblockCatalog implements CatalogInterface
{
    public function getServices(): array
    {
        return $this->loadServices();
    }

    public function getMasters(): array
    {
        return $this->loadMasters();
    }

    public function getService(int $id): ?array
    {
        foreach ($this->getServices() as $service) {
            if ($service['id'] === $id) {
                return $service;
            }
        }

        return null;
    }

    public function getMaster(int $id): ?array
    {
        foreach ($this->getMasters() as $master) {
            if ($master['id'] === $id) {
                return $master;
            }
        }

        return null;
    }

    private function loadServices(): array
    {
        $iblockId = $this->getIblockId('services');
        if ($iblockId === 0) {
            return [];
        }

        $rows = $this->fetchElements($iblockId, [
            'ID',
            'NAME',
            'SORT',
            'PREVIEW_TEXT',
            'DETAIL_TEXT',
            'DETAIL_PICTURE',
            'PROPERTY_PRICE',
            'PROPERTY_DURATION',
        ]);

        $result = [];
        foreach ($rows as $row) {
            $imageId = (int)$row['DETAIL_PICTURE'];
            $description = trim((string)($row['PREVIEW_TEXT'] ?: $row['DETAIL_TEXT']));
            $result[] = [
                'id' => (int)$row['ID'],
                'name' => (string)$row['NAME'],
                'sort' => (int)$row['SORT'],
                'description' => $description,
                'price' => (int)($row['PROPERTY_PRICE_VALUE'] ?? 0),
                'duration' => (int)($row['PROPERTY_DURATION_VALUE'] ?? 0),
                'imageId' => $imageId,
                'image' => $imageId > 0 ? (string)\CFile::GetPath($imageId) : '',
            ];
        }

        return $result;
    }

    private function loadMasters(): array
    {
        $iblockId = $this->getIblockId('masters');
        if ($iblockId === 0) {
            return [];
        }

        $rows = $this->fetchElements($iblockId, [
            'ID',
            'NAME',
            'SORT',
            'PREVIEW_TEXT',
            'DETAIL_TEXT',
            'DETAIL_PICTURE',
            'PROPERTY_SPECIALIZATION',
            'PROPERTY_EXPERIENCE',
        ]);

        $result = [];
        foreach ($rows as $row) {
            $imageId = (int)$row['DETAIL_PICTURE'];
            $specialization = trim((string)($row['PROPERTY_SPECIALIZATION_VALUE'] ?? ''));
            if ($specialization === '') {
                $specialization = trim((string)$row['PREVIEW_TEXT']);
            }
            $result[] = [
                'id' => (int)$row['ID'],
                'name' => (string)$row['NAME'],
                'sort' => (int)$row['SORT'],
                'specialization' => $specialization,
                'bio' => trim((string)$row['DETAIL_TEXT']),
                'experience' => trim((string)($row['PROPERTY_EXPERIENCE_VALUE'] ?? '')),
                'imageId' => $imageId,
                'image' => $imageId > 0 ? (string)\CFile::GetPath($imageId) : '',
            ];
        }

        return $result;
    }

    private function getIblockId(string $code): int
    {
        if (!Loader::includeModule('iblock')) {
            return 0;
        }

        $row = IblockTable::query()
            ->setSelect(['ID'])
            ->where('CODE', $code)
            ->where('ACTIVE', 'Y')
            ->setLimit(1)
            ->fetch();

        return $row ? (int)$row['ID'] : 0;
    }

    private function fetchElements(int $iblockId, array $select): array
    {
        $result = [];
        $rs = \CIBlockElement::GetList(
            ['SORT' => 'ASC', 'ID' => 'ASC'],
            [
                'IBLOCK_ID' => $iblockId,
                'ACTIVE' => 'Y',
                'CHECK_PERMISSIONS' => 'N',
            ],
            false,
            false,
            $select
        );

        while ($row = $rs->Fetch()) {
            $result[] = $row;
        }

        return $result;
    }
}
