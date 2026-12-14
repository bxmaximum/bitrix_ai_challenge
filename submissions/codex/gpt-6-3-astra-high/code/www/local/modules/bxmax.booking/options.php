<?php
declare(strict_types=1);
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true || !$USER->IsAdmin()) {
    return;
}
$module_id = 'bxmax.booking';
$tabs = new CAdminTabControl('lakRights', [['DIV' => 'access', 'TAB' => 'Права', 'TITLE' => 'Права на заявки и расписание']]);
?>
<form method="post" action="<?=htmlspecialcharsbx($APPLICATION->GetCurPageParam())?>">
    <?=bitrix_sessid_post()?>
    <?php $tabs->Begin(); $tabs->BeginNextTab();
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/admin/group_rights.php';
    $tabs->Buttons(); ?>
    <input type="submit" name="Update" value="Сохранить" class="adm-btn-save">
    <?php $tabs->End(); ?>
</form>
