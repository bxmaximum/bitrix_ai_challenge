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

$APPLICATION->SetTitle('Заявки на запись');

$slotRepository = ServiceLocator::getInstance()->get(SlotRepositoryInterface::class);
$entryRepository = ServiceLocator::getInstance()->get(EntryRepositoryInterface::class);
$catalog = ServiceLocator::getInstance()->get(CatalogInterface::class);

$sTableID = 'tbl_bxmax_booking_entries';
$lAdmin = new CAdminList($sTableID);
$lAdmin->AddHeaders([
    ['id' => 'ID', 'content' => 'ID', 'sort' => 'ID', 'default' => true, 'align' => 'right'],
    ['id' => 'MASTER', 'content' => 'Мастер', 'default' => true],
    ['id' => 'SLOT', 'content' => 'Дата и время слота', 'default' => true],
    ['id' => 'SERVICE', 'content' => 'Услуга', 'default' => true],
    ['id' => 'NAME', 'content' => 'Имя', 'default' => true],
    ['id' => 'PHONE', 'content' => 'Телефон', 'default' => true],
    ['id' => 'CONSENT_AT', 'content' => 'Время согласия', 'default' => true],
]);

if ($right >= 'W')
{
    $lAdmin->AddGroupActionTable(
        ['delete' => 'Удалить выбранные'],
        ['disable_action_target' => true]
    );

    $groupIds = $lAdmin->GroupAction();
    if (is_array($groupIds))
    {
        $action = (string)$lAdmin->GetAction();
        if ($action === 'delete')
        {
            foreach ($groupIds as $id)
            {
                $entryRepository->delete((int)$id);
            }
        }
    }
}

$masters = [];
foreach ($catalog->getMasters() as $master)
{
    $masters[$master['id']] = $master['name'];
}
$services = [];
foreach ($catalog->getServices() as $service)
{
    $services[$service['id']] = $service['name'];
}

$entries = $entryRepository->getList(500);
$slots = [];
if ($entries !== [])
{
    $slotIds = array_map(static fn(array $entry): int => $entry['SLOT_ID'], $entries);
    foreach ($slotRepository->findByIds($slotIds) as $slot)
    {
        $slots[$slot['ID']] = $slot;
    }
}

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
    if ((string)$value === '')
    {
        return '';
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

foreach ($entries as $entry)
{
    $slot = $slots[$entry['SLOT_ID']] ?? null;
    $row = $lAdmin->AddRow($entry['ID'], [
        'ID' => $entry['ID'],
        'MASTER' => $masterName = ($slot ? ($masters[$slot['MASTER_ID']] ?? 'Мастер #' . $slot['MASTER_ID']) : '—'),
        'SLOT' => $slot ? $formatDate($slot['STARTS_AT']) . ' — ' . $formatDate($slot['ENDS_AT']) : '—',
        'SERVICE' => $services[$entry['SERVICE_ID']] ?? 'Услуга #' . $entry['SERVICE_ID'],
        'NAME' => $entry['NAME'],
        'PHONE' => $entry['PHONE'],
        'CONSENT_AT' => $formatDate($entry['CONSENT_AT']),
    ]);

    $row->AddViewField('MASTER', htmlspecialcharsbx($masterName));
    $row->AddViewField('NAME', htmlspecialcharsbx($entry['NAME']));
    $row->AddViewField('PHONE', htmlspecialcharsbx($entry['PHONE']));

    if ($right >= 'W')
    {
        $row->AddActions([
            [
                'ICON' => 'delete',
                'TEXT' => 'Удалить',
                'TITLE' => 'Удалить заявку и освободить слот',
                'ACTION' => 'if (confirm("Удалить заявку? Слот будет освобождён.")) '
                    . $lAdmin->ActionDoGroup($entry['ID'], 'delete'),
            ],
        ]);
    }
}

$lAdmin->CheckListMode();

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';
?>
<?php if ($right < 'W'): ?>
    <div class="adm-info-message">Режим просмотра: изменение заявок недоступно.</div>
<?php endif; ?>
<?php
$lAdmin->DisplayList();
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
