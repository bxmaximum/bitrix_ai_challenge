<?php
declare(strict_types=1);

namespace Bxmax\Booking\Repository;

use Bitrix\Iblock\Iblock;
use Bitrix\Iblock\IblockTable;

final class Catalog
{
    /** Only the two public studio catalogues are exposed. */
    public function items(string $code, bool $active = true): array
    {
        $block = IblockTable::getRow([
            'filter' => ['=CODE' => $code, '=IBLOCK_TYPE_ID' => 'lak', '=ACTIVE' => 'Y'],
            'select' => ['ID'],
        ]);
        if (!$block || \CIBlock::GetPermission($block['ID']) < 'R') {
            return [];
        }
        $entity = Iblock::wakeUp((int)$block['ID'])->getEntityDataClass();
        $select = ['ID', 'NAME', 'PREVIEW_TEXT', 'PHOTO' => 'PHOTO_ID.VALUE'];
        if ($code === 'services') {
            $select['COST'] = 'PRICE.VALUE';
        }
        $rows = $entity::getList([
            'select' => $select,
            'filter' => $active ? ['=ACTIVE' => 'Y'] : [],
            'order' => ['SORT' => 'ASC', 'ID' => 'ASC'],
        ])->fetchAll();

        return array_column($rows, null, 'ID');
    }
}
