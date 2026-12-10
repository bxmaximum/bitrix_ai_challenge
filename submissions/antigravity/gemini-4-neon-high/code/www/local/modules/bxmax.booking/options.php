<?php

declare(strict_types=1);

use Bitrix\Main\Context;
use Bitrix\Main\Localization\Loc;

/** @var CMain $APPLICATION */

Loc::loadMessages(__FILE__);
Loc::loadMessages($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/options.php');

$module_id = 'bxmax.booking';
$moduleRight = $APPLICATION->GetGroupRight($module_id);

if ($moduleRight < 'R')
{
    $APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));
}

$arAllOptions = [
    Loc::getMessage('BXMAX_BOOKING_OPT_SECTION_GENERAL'),
    ['admin_email', Loc::getMessage('BXMAX_BOOKING_OPT_ADMIN_EMAIL'), 'admin@laktochka.ru', ['text', 40]],
    ['schedule_days', Loc::getMessage('BXMAX_BOOKING_OPT_SCHEDULE_DAYS'), '14', ['text', 10]],
    ['work_hour_start', Loc::getMessage('BXMAX_BOOKING_OPT_WORK_START'), '10', ['text', 10]],
    ['work_hour_end', Loc::getMessage('BXMAX_BOOKING_OPT_WORK_END'), '20', ['text', 10]],
    ['slot_step_minutes', Loc::getMessage('BXMAX_BOOKING_OPT_SLOT_STEP'), '60', ['text', 10]],
];

$aTabs = [
    [
        'DIV' => 'edit_settings',
        'TAB' => Loc::getMessage('MAIN_TAB_SET'),
        'TITLE' => Loc::getMessage('BXMAX_BOOKING_OPT_TITLE'),
    ],
    [
        'DIV' => 'edit_rights',
        'TAB' => Loc::getMessage('MAIN_TAB_RIGHTS'),
        'TITLE' => Loc::getMessage('MAIN_TAB_TITLE_RIGHTS'),
    ],
];

$request = Context::getCurrent()->getRequest();
if (
    $request->isPost()
    && $moduleRight >= 'W'
    && check_bitrix_sessid()
    && ($request->getPost('Update') !== null || $request->getPost('Apply') !== null)
)
{
    __AdmSettingsSaveOptions($module_id, $arAllOptions);
}

$tabControl = new CAdminTabControl('tabControl', $aTabs);
?>
<form method="post" action="<?= htmlspecialcharsbx($APPLICATION->GetCurPage()) ?>?mid=<?= urlencode($module_id) ?>&amp;lang=<?= htmlspecialcharsbx(LANGUAGE_ID) ?>">
    <?= bitrix_sessid_post() ?>
    <?php
    $tabControl->Begin();
    $tabControl->BeginNextTab();
    __AdmSettingsDrawList($module_id, $arAllOptions);

    $tabControl->BeginNextTab();
    require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/admin/group_rights.php';

    $tabControl->Buttons();
    ?>
    <input
        type="submit"
        name="Update"
        value="<?= Loc::getMessage('MAIN_SAVE') ?>"
        class="adm-btn-save"
        <?= $moduleRight < 'W' ? 'disabled' : '' ?>
    >
    <input
        type="submit"
        name="Apply"
        value="<?= Loc::getMessage('MAIN_OPT_APPLY') ?>"
        <?= $moduleRight < 'W' ? 'disabled' : '' ?>
    >
    <?php $tabControl->End(); ?>
</form>
