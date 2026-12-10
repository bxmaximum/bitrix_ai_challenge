<?php

declare(strict_types=1);

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Text\HtmlFilter;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UI\Filter;
use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;
use Bxmax\Booking\Internals\Model\SlotTable;
use Bxmax\Booking\Internals\Service\SlotService;

/**
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';

Loc::loadMessages(__FILE__);

$moduleId = 'bxmax.booking';
$moduleRight = $APPLICATION->GetGroupRight($moduleId);
if ($moduleRight < 'R')
{
    $APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));
}

if (!Loader::includeModule($moduleId))
{
    $APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));
}

/** @var CatalogRepositoryInterface $catalogRepository */
$catalogRepository = ServiceLocator::getInstance()->get(CatalogRepositoryInterface::class);
/** @var SlotService $slotService */
$slotService = ServiceLocator::getInstance()->get(SlotService::class);

$mastersMap = $catalogRepository->getMastersMap();

$tableId = 'tbl_bxmax_booking_slots';
$sort = new CAdminUiSorting($tableId, 'STARTS_AT', 'asc');
$list = new CAdminUiList($tableId, $sort);

if ($moduleRight >= 'W' && ($ids = $list->GroupAction()) && check_bitrix_sessid())
{
    $action = $list->GetAction();
    if (in_array($action, ['close', 'open'], true))
    {
        if ($list->IsGroupActionToAll())
        {
            $ids = [];
            $allRows = SlotTable::query()->setSelect(['ID'])->fetchAll();
            foreach ($allRows as $row)
            {
                $ids[] = (int)$row['ID'];
            }
        }

        foreach ($ids as $id)
        {
            $id = (int)$id;
            if ($id <= 0)
            {
                continue;
            }

            $res = $action === 'close' ? $slotService->closeSlot($id) : $slotService->openSlot($id);
            if (!$res->isSuccess())
            {
                $list->AddGroupError(implode('; ', $res->getErrorMessages()), $id);
            }
        }
    }
}

$filterFields = [
    [
        'id' => 'MASTER_ID',
        'name' => Loc::getMessage('BXMAX_SLOTS_COL_MASTER'),
        'type' => 'list',
        'items' => $mastersMap,
        'default' => true,
    ],
    [
        'id' => 'STARTS_AT',
        'name' => Loc::getMessage('BXMAX_SLOTS_COL_DATE'),
        'type' => 'date',
        'default' => true,
    ],
    [
        'id' => 'IS_CLOSED',
        'name' => Loc::getMessage('BXMAX_SLOTS_COL_CLOSED'),
        'type' => 'list',
        'items' => [
            'N' => Loc::getMessage('BXMAX_SLOTS_FILTER_OPEN'),
            'Y' => Loc::getMessage('BXMAX_SLOTS_FILTER_CLOSED'),
        ],
        'default' => true,
    ],
];

$list->AddHeaders([
    ['id' => 'ID', 'content' => 'ID', 'sort' => 'ID', 'default' => true],
    ['id' => 'MASTER_ID', 'content' => Loc::getMessage('BXMAX_SLOTS_COL_MASTER'), 'sort' => 'MASTER_ID', 'default' => true],
    ['id' => 'STARTS_AT', 'content' => Loc::getMessage('BXMAX_SLOTS_COL_STARTS_AT'), 'sort' => 'STARTS_AT', 'default' => true],
    ['id' => 'ENDS_AT', 'content' => Loc::getMessage('BXMAX_SLOTS_COL_ENDS_AT'), 'sort' => 'ENDS_AT', 'default' => true],
    ['id' => 'STATUS', 'content' => Loc::getMessage('BXMAX_SLOTS_COL_STATUS'), 'sort' => 'IS_CLOSED', 'default' => true],
]);

$query = SlotTable::query()
    ->setSelect([
        'ID',
        'MASTER_ID',
        'STARTS_AT',
        'ENDS_AT',
        'IS_CLOSED',
        'ENTRY_ID' => 'ENTRY.ID',
        'ENTRY_NAME' => 'ENTRY.NAME',
    ]);

$filterOption = new Filter\Options($tableId);
$filterData = $filterOption->getFilter($filterFields);

if (!empty($filterData['MASTER_ID']))
{
    $query->where('MASTER_ID', (int)$filterData['MASTER_ID']);
}
if (!empty($filterData['STARTS_AT_from']))
{
    $query->where('STARTS_AT', '>=', new DateTime((string)$filterData['STARTS_AT_from']));
}
if (!empty($filterData['STARTS_AT_to']))
{
    $query->where('STARTS_AT', '<=', new DateTime((string)$filterData['STARTS_AT_to']));
}
if (!empty($filterData['IS_CLOSED']) && in_array($filterData['IS_CLOSED'], ['Y', 'N'], true))
{
    $query->where('IS_CLOSED', (string)$filterData['IS_CLOSED']);
}

$allowedSorts = ['ID', 'MASTER_ID', 'STARTS_AT', 'ENDS_AT', 'IS_CLOSED'];
$sortBy = strtoupper((string)$sort->getField());
if (!in_array($sortBy, $allowedSorts, true))
{
    $sortBy = 'STARTS_AT';
}
$sortOrder = strtoupper((string)$sort->getOrder()) === 'DESC' ? 'DESC' : 'ASC';
$query->setOrder([$sortBy => $sortOrder, 'ID' => 'ASC']);

if ($list->isTotalCountRequest())
{
    $query->countTotal(true);
}

$nav = $list->getPageNavigation('pages-bxmax-booking-slots');
$query->setOffset($nav->getOffset());
$query->setLimit($nav->getLimit() + 1);

$res = $query->exec();
if ($list->isTotalCountRequest())
{
    $list->sendTotalCountResponse($res->getCount());
}

$rows = $res->fetchAll();
$hasMore = count($rows) > $nav->getLimit();
if ($hasMore)
{
    array_pop($rows);
}
$nav->setRecordCount($nav->getOffset() + count($rows) + ($hasMore ? 1 : 0));
$list->setNavigation($nav, Loc::getMessage('BXMAX_SLOTS_NAV_TITLE'), false);

foreach ($rows as $item)
{
    $slotId = (int)$item['ID'];
    $masterId = (int)$item['MASTER_ID'];
    $isClosed = ((string)$item['IS_CLOSED']) === 'Y';
    $entryId = $item['ENTRY_ID'] !== null ? (int)$item['ENTRY_ID'] : null;

    $masterLabel = $mastersMap[$masterId] ?? ('#' . $masterId);
    $startsText = $item['STARTS_AT'] instanceof DateTime ? $item['STARTS_AT']->format('d.m.Y H:i') : '';
    $endsText = $item['ENDS_AT'] instanceof DateTime ? $item['ENDS_AT']->format('d.m.Y H:i') : '';

    if ($entryId !== null)
    {
        $statusHtml = '<span style="color:#b45309;font-weight:600;">'
            . Loc::getMessage('BXMAX_SLOTS_STATUS_BOOKED', ['#ID#' => (string)$entryId])
            . '</span>';
    }
    elseif ($isClosed)
    {
        $statusHtml = '<span style="color:#b91c1c;font-weight:600;">'
            . Loc::getMessage('BXMAX_SLOTS_STATUS_CLOSED')
            . '</span>';
    }
    else
    {
        $statusHtml = '<span style="color:#15803d;font-weight:600;">'
            . Loc::getMessage('BXMAX_SLOTS_STATUS_FREE')
            . '</span>';
    }

    $row = $list->AddRow($slotId, [
        'ID' => $slotId,
        'MASTER_ID' => HtmlFilter::encode($masterLabel),
        'STARTS_AT' => HtmlFilter::encode($startsText),
        'ENDS_AT' => HtmlFilter::encode($endsText),
        'STATUS' => $statusHtml,
    ]);
    $row->AddViewField('STATUS', $statusHtml);

    if ($moduleRight >= 'W')
    {
        $actions = [];
        if ($isClosed)
        {
            $actions[] = [
                'TEXT' => Loc::getMessage('BXMAX_SLOTS_ACTION_OPEN'),
                'ACTION' => $list->ActionDoGroup($slotId, 'open'),
            ];
        }
        else
        {
            $actions[] = [
                'TEXT' => Loc::getMessage('BXMAX_SLOTS_ACTION_CLOSE'),
                'ACTION' => $list->ActionDoGroup($slotId, 'close'),
            ];
        }
        $row->AddActions($actions);
    }
}

if ($moduleRight >= 'W')
{
    $list->AddGroupActionTable([
        'close' => Loc::getMessage('BXMAX_SLOTS_ACTION_CLOSE'),
        'open' => Loc::getMessage('BXMAX_SLOTS_ACTION_OPEN'),
    ]);
}

$list->CheckListMode();

$APPLICATION->SetTitle(Loc::getMessage('BXMAX_SLOTS_PAGE_TITLE'));
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';

$list->DisplayFilter($filterFields);
$list->DisplayList();

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
