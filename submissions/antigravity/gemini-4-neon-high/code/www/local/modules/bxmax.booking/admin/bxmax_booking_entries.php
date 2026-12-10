<?php

declare(strict_types=1);

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Text\HtmlFilter;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UI\Filter;
use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;
use Bxmax\Booking\Internals\Model\EntryTable;
use Bxmax\Booking\Internals\Service\BookingService;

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
/** @var BookingService $bookingService */
$bookingService = ServiceLocator::getInstance()->get(BookingService::class);

$mastersMap = $catalogRepository->getMastersMap();
$servicesMap = $catalogRepository->getServicesMap();

$tableId = 'tbl_bxmax_booking_entries';
$sort = new CAdminUiSorting($tableId, 'ID', 'desc');
$list = new CAdminUiList($tableId, $sort);

if ($moduleRight >= 'W' && ($ids = $list->GroupAction()) && check_bitrix_sessid())
{
    $action = $list->GetAction();
    if ($action === 'delete')
    {
        if ($list->IsGroupActionToAll())
        {
            $ids = [];
            $allRows = EntryTable::query()->setSelect(['ID'])->fetchAll();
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

            $res = $bookingService->deleteBooking($id);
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
        'name' => Loc::getMessage('BXMAX_ENTRIES_COL_MASTER'),
        'type' => 'list',
        'items' => $mastersMap,
        'default' => true,
    ],
    [
        'id' => 'SERVICE_ID',
        'name' => Loc::getMessage('BXMAX_ENTRIES_COL_SERVICE'),
        'type' => 'list',
        'items' => $servicesMap,
        'default' => true,
    ],
    [
        'id' => 'SLOT_STARTS_AT',
        'name' => Loc::getMessage('BXMAX_ENTRIES_COL_SLOT_TIME'),
        'type' => 'date',
        'default' => true,
    ],
    [
        'id' => 'PHONE',
        'name' => Loc::getMessage('BXMAX_ENTRIES_COL_PHONE'),
        'type' => 'string',
        'default' => false,
    ],
];

$list->AddHeaders([
    ['id' => 'ID', 'content' => 'ID', 'sort' => 'ID', 'default' => true],
    ['id' => 'MASTER_ID', 'content' => Loc::getMessage('BXMAX_ENTRIES_COL_MASTER'), 'sort' => 'SLOT.MASTER_ID', 'default' => true],
    ['id' => 'SLOT_TIME', 'content' => Loc::getMessage('BXMAX_ENTRIES_COL_SLOT_TIME'), 'sort' => 'SLOT.STARTS_AT', 'default' => true],
    ['id' => 'SERVICE_ID', 'content' => Loc::getMessage('BXMAX_ENTRIES_COL_SERVICE'), 'sort' => 'SERVICE_ID', 'default' => true],
    ['id' => 'NAME', 'content' => Loc::getMessage('BXMAX_ENTRIES_COL_NAME'), 'sort' => 'NAME', 'default' => true],
    ['id' => 'PHONE', 'content' => Loc::getMessage('BXMAX_ENTRIES_COL_PHONE'), 'sort' => 'PHONE', 'default' => true],
    ['id' => 'CONSENT_AT', 'content' => Loc::getMessage('BXMAX_ENTRIES_COL_CONSENT_AT'), 'sort' => 'CONSENT_AT', 'default' => true],
    ['id' => 'CREATED_AT', 'content' => Loc::getMessage('BXMAX_ENTRIES_COL_CREATED_AT'), 'sort' => 'CREATED_AT', 'default' => false],
]);

$query = EntryTable::query()
    ->setSelect([
        'ID',
        'SLOT_ID',
        'SERVICE_ID',
        'NAME',
        'PHONE',
        'CONSENT_AT',
        'CREATED_AT',
        'MASTER_ID' => 'SLOT.MASTER_ID',
        'SLOT_STARTS_AT' => 'SLOT.STARTS_AT',
        'SLOT_ENDS_AT' => 'SLOT.ENDS_AT',
    ]);

$filterOption = new Filter\Options($tableId);
$filterData = $filterOption->getFilter($filterFields);

if (!empty($filterData['MASTER_ID']))
{
    $query->where('SLOT.MASTER_ID', (int)$filterData['MASTER_ID']);
}
if (!empty($filterData['SERVICE_ID']))
{
    $query->where('SERVICE_ID', (int)$filterData['SERVICE_ID']);
}
if (!empty($filterData['SLOT_STARTS_AT_from']))
{
    $query->where('SLOT.STARTS_AT', '>=', new DateTime((string)$filterData['SLOT_STARTS_AT_from']));
}
if (!empty($filterData['SLOT_STARTS_AT_to']))
{
    $query->where('SLOT.STARTS_AT', '<=', new DateTime((string)$filterData['SLOT_STARTS_AT_to']));
}
if (!empty($filterData['PHONE']))
{
    $query->whereLike('PHONE', '%' . (string)$filterData['PHONE'] . '%');
}
if (!empty($filterData['FIND']))
{
    $find = '%' . (string)$filterData['FIND'] . '%';
    $query->where(
        \Bitrix\Main\ORM\Query\Query::filter()
            ->logic('or')
            ->whereLike('NAME', $find)
            ->whereLike('PHONE', $find)
    );
}

$allowedSorts = ['ID', 'SLOT.MASTER_ID', 'SLOT.STARTS_AT', 'SERVICE_ID', 'NAME', 'PHONE', 'CONSENT_AT', 'CREATED_AT'];
$sortBy = strtoupper((string)$sort->getField());
if (!in_array($sortBy, $allowedSorts, true))
{
    $sortBy = 'ID';
}
$sortOrder = strtoupper((string)$sort->getOrder()) === 'ASC' ? 'ASC' : 'DESC';
$query->setOrder([$sortBy => $sortOrder]);

if ($list->isTotalCountRequest())
{
    $query->countTotal(true);
}

$nav = $list->getPageNavigation('pages-bxmax-booking-entries');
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
$list->setNavigation($nav, Loc::getMessage('BXMAX_ENTRIES_NAV_TITLE'), false);

foreach ($rows as $item)
{
    $entryId = (int)$item['ID'];
    $masterId = (int)($item['MASTER_ID'] ?? 0);
    $serviceId = (int)($item['SERVICE_ID'] ?? 0);

    $masterLabel = $mastersMap[$masterId] ?? ('#' . $masterId);
    $serviceLabel = $servicesMap[$serviceId] ?? ('#' . $serviceId);

    $slotTime = '';
    if ($item['SLOT_STARTS_AT'] instanceof DateTime && $item['SLOT_ENDS_AT'] instanceof DateTime)
    {
        $slotTime = $item['SLOT_STARTS_AT']->format('d.m.Y H:i') . '–' . $item['SLOT_ENDS_AT']->format('H:i');
    }

    $consentText = $item['CONSENT_AT'] instanceof DateTime ? $item['CONSENT_AT']->format('d.m.Y H:i:s') : '';
    $createdText = $item['CREATED_AT'] instanceof DateTime ? $item['CREATED_AT']->format('d.m.Y H:i:s') : '';

    $row = $list->AddRow($entryId, [
        'ID' => $entryId,
        'MASTER_ID' => HtmlFilter::encode($masterLabel),
        'SLOT_TIME' => HtmlFilter::encode($slotTime),
        'SERVICE_ID' => HtmlFilter::encode($serviceLabel),
        'NAME' => HtmlFilter::encode((string)$item['NAME']),
        'PHONE' => HtmlFilter::encode((string)$item['PHONE']),
        'CONSENT_AT' => HtmlFilter::encode($consentText),
        'CREATED_AT' => HtmlFilter::encode($createdText),
    ]);

    if ($moduleRight >= 'W')
    {
        $row->AddActions([
            [
                'ICON' => 'delete',
                'TEXT' => Loc::getMessage('BXMAX_ENTRIES_ACTION_DELETE'),
                'ACTION' => "if(confirm('" . CUtil::JSEscape(Loc::getMessage('BXMAX_ENTRIES_CONFIRM_DELETE')) . "')) " . $list->ActionDoGroup($entryId, 'delete'),
            ],
        ]);
    }
}

if ($moduleRight >= 'W')
{
    $list->AddGroupActionTable([
        'delete' => Loc::getMessage('BXMAX_ENTRIES_ACTION_DELETE'),
    ]);
}

$list->CheckListMode();

$APPLICATION->SetTitle(Loc::getMessage('BXMAX_ENTRIES_PAGE_TITLE'));
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';

$list->DisplayFilter($filterFields);
$list->DisplayList();

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
