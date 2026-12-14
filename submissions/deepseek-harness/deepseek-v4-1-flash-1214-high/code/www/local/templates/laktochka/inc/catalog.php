<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    exit;
}

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Loader;

function laktochka_iblock_id(string $code): int
{
    if (!Loader::includeModule('iblock'))
    {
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

function laktochka_iblock_elements(int $iblockId, array $select): array
{
    $result = [];
    if ($iblockId <= 0)
    {
        return $result;
    }

    $rs = CIBlockElement::GetList(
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
    while ($row = $rs->Fetch())
    {
        $result[] = $row;
    }

    return $result;
}

function laktochka_services(): array
{
    static $cache = null;
    if ($cache !== null)
    {
        return $cache;
    }

    $iblockId = laktochka_iblock_id('services');
    $rows = laktochka_iblock_elements($iblockId, [
        'ID',
        'NAME',
        'SORT',
        'PREVIEW_TEXT',
        'DETAIL_TEXT',
        'DETAIL_PICTURE',
        'PROPERTY_PRICE',
        'PROPERTY_DURATION',
    ]);

    $cache = [];
    foreach ($rows as $row)
    {
        $imageId = (int)$row['DETAIL_PICTURE'];
        $cache[] = [
            'id' => (int)$row['ID'],
            'name' => (string)$row['NAME'],
            'description' => trim((string)($row['PREVIEW_TEXT'] ?: $row['DETAIL_TEXT'])),
            'price' => (int)($row['PROPERTY_PRICE_VALUE'] ?? 0),
            'duration' => (int)($row['PROPERTY_DURATION_VALUE'] ?? 0),
            'image' => $imageId > 0 ? (string)CFile::GetPath($imageId) : '',
        ];
    }

    return $cache;
}

function laktochka_masters(): array
{
    static $cache = null;
    if ($cache !== null)
    {
        return $cache;
    }

    $iblockId = laktochka_iblock_id('masters');
    $rows = laktochka_iblock_elements($iblockId, [
        'ID',
        'NAME',
        'SORT',
        'PREVIEW_TEXT',
        'DETAIL_TEXT',
        'DETAIL_PICTURE',
        'PROPERTY_SPECIALIZATION',
        'PROPERTY_EXPERIENCE',
    ]);

    $cache = [];
    foreach ($rows as $row)
    {
        $imageId = (int)$row['DETAIL_PICTURE'];
        $specialization = trim((string)($row['PROPERTY_SPECIALIZATION_VALUE'] ?? ''));
        if ($specialization === '')
        {
            $specialization = trim((string)$row['PREVIEW_TEXT']);
        }
        $cache[] = [
            'id' => (int)$row['ID'],
            'name' => (string)$row['NAME'],
            'specialization' => $specialization,
            'bio' => trim((string)$row['DETAIL_TEXT']),
            'experience' => trim((string)($row['PROPERTY_EXPERIENCE_VALUE'] ?? '')),
            'image' => $imageId > 0 ? (string)CFile::GetPath($imageId) : '',
        ];
    }

    return $cache;
}
