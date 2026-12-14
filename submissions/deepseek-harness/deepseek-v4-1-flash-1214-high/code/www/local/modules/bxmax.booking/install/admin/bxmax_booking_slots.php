<?php

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bxmax\Booking\Internals\Contract\Repository\EntryRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Service\CatalogInterface;

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin.php';

/** @global CMain $APPLICATION */
global $APPLICATION;

if (!Loader::includeModule('bxmax.booking'))
{
    $APPLICATION->AuthForm('Модуль онлайн-записи не установлен');
}

$right = $APPLICATION->GetGroupRight('bxmax.booking');
if ($right < 'R')
{
    $APPLICATION->AuthForm('Доступ запрещён');
}

$APPLICATION->SetTitle('Слоты расписания');

$slotRepository = ServiceLocator::getInstance()->get(SlotRepositoryInterface::class);
$entryRepository = ServiceLocator::getInstance()->get(EntryRepositoryInterface::class);
$catalog = ServiceLocator::getInstance()->get(CatalogInterface::class);

$sTableID = 'tbl_bxmax_booking_slots';
$lAdmin = new CAdminList($sTableID);
$arFilterFields = ['find_master_id', 'find_date'];
$lAdmin->InitFilter($arFilterFields);

$findMasterId = (int)($GLOBALS['find_master_id'] ?? ($_REQUEST['find_master_id'] ?? 0));
$findDate = trim((string)($GLOBALS['find_date'] ?? ($_REQUEST['find_date'] ?? '')));

$lAdmin->AddHeaders([
    ['id' => 'ID', 'content' => 'ID', 'sort' => 'ID', 'default' => true, 'align' => 'right'],
    ['id' => 'MASTER', 'content' => 'Мастер', 'default' => true],
    ['id' => 'STARTS_AT', 'content' => 'Начало', 'default' => true],
    ['id' => 'ENDS_AT', 'content' => 'Окончание', 'default' => true],
    ['id' => 'STATUS', 'content' => 'Статус', 'default' => true],
]);

if ($right >= 'W')
{
    $lAdmin->AddGroupActionTable(
        [
            'close' => 'Закрыть выбранные',
            'open' => 'Открыть выбранные',
        ],
        ['disable_action_target' => true]
    );

    $groupIds = $lAdmin->GroupAction();
    if (is_array($groupIds))
    {
        $action = (string)$lAdmin->GetAction();
        if ($action === 'close' || $action === 'open')
        {
            foreach ($groupIds as $id)
            {
                $slotRepository->setClosed((int)$id, $action === 'close');
            }
        }
    }
}

$masters = [];
foreach ($catalog->getMasters() as $master)
{
    $masters[$master['id']] = $master['name'];
}

$slots = $slotRepository->getListForAdmin($findMasterId > 0 ? $findMasterId : null, $findDate !== '' ? $findDate : null);
$slotIds = array_map(static fn(array $slot): int => $slot['ID'], $slots);
$taken = array_flip($entryRepository->getTakenSlotIds($slotIds));

$formatDate = static function (mixed $value): string
{
    if ($value instanceof \Bitrix\Main\Type\DateTime)
    {
        return $value->format('d.m.Y H:i');
    }
    if ($value instanceof \DateTimeInterface)
    {
        return $value->format('d.m.Y H:i');
    }

    try
    {
        return (new \Bitrix\Main\Type\DateTime((string)$value, 'Y-m-d H:i:s'))->format('d.m.Y H:i');
    }
    catch (\Throwable $exception)
    {
        return (string)$value;
    }
};

foreach ($slots as $slot)
{
    $isClosed = $slot['CLOSED'] === 'Y';
    $isTaken = isset($taken[$slot['ID']]);
    $status = $isClosed ? 'Закрыт' : ($isTaken ? 'Занят' : 'Свободен');
    $row = $lAdmin->AddRow($slot['ID'], [
        'ID' => $slot['ID'],
        'MASTER' => $masters[$slot['MASTER_ID']] ?? 'Мастер #' . $slot['MASTER_ID'],
        'STARTS_AT' => $formatDate($slot['STARTS_AT']),
        'ENDS_AT' => $formatDate($slot['ENDS_AT']),
        'STATUS' => $status,
    ]);
    $row->AddViewField('MASTER', htmlspecialcharsbx($masters[$slot['MASTER_ID']] ?? 'Мастер #' . $slot['MASTER_ID']));

    if ($right >= 'W')
    {
        $action = $isClosed ? 'open' : 'close';
        $text = $isClosed ? 'Открыть' : 'Закрыть';
        $row->AddActions([
            [
                'ICON' => $isClosed ? 'unlock' : 'lock',
                'TEXT' => $text,
                'TITLE' => $isClosed ? 'Сделать слот доступным для записи' : 'Закрыть слот для записи',
                'ACTION' => $lAdmin->ActionDoGroup($slot['ID'], $action),
            ],
        ]);
    }
}

$lAdmin->CheckListMode();

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';
?>
<form name="find_form" method="GET" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>?">
    <input type="hidden" name="lang" value="<?= htmlspecialcharsbx(LANGUAGE_ID) ?>">
    <?php
    $oFilter = new CAdminFilter(
        $sTableID . '_filter',
        [
            'find_master_id' => 'Мастер',
            'find_date' => 'Дата',
        ]
    );
    $oFilter->Begin();
    ?>
    <tr>
        <td>Мастер:</td>
        <td>
            <select name="find_master_id">
                <option value="">Все</option>
                <?php foreach ($masters as $id => $name): ?>
                    <option value="<?= (int)$id ?>"<?= $findMasterId === (int)$id ? ' selected' : '' ?>>
                        <?= htmlspecialcharsbx($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <tr>
        <td>Дата:</td>
        <td><input type="date" name="find_date" value="<?= htmlspecialcharsbx($findDate) ?>"></td>
    </tr>
    <?php
    $oFilter->Buttons([
        'table_id' => $sTableID,
        'url' => $APPLICATION->GetCurPage() . '?lang=' . urlencode(LANGUAGE_ID),
        'form' => 'find_form',
    ]);
    $oFilter->End();
    ?>
</form>
<?php if ($right < 'W'): ?>
    <div class="adm-info-message">Режим просмотра: закрытие и открытие слотов недоступно.</div>
<?php endif; ?>
<?php
$lAdmin->DisplayList();
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
