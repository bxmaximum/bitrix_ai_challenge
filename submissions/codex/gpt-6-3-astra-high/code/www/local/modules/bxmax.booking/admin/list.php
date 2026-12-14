<?php
declare(strict_types=1);

use Bitrix\Main\{Context, Loader};
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Model\{EntryTable, SlotTable};
use Bxmax\Booking\Service\Studio;

if (!isset($studioPage)) {
    exit;
}
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';
$right = $APPLICATION->GetGroupRight('bxmax.booking');
if ($right < 'R' || !Loader::includeModule('bxmax.booking')) {
    $APPLICATION->AuthForm('Доступ запрещён');
}
$isSlots = $studioPage === 'slots';
$APPLICATION->SetTitle($isSlots ? 'Расписание мастеров' : 'Заявки на запись');
$request = Context::getCurrent()->getRequest();
$tableId = 'lak_' . $studioPage;
$sort = new CAdminSorting($tableId, 'ID', $isSlots ? 'asc' : 'desc');
$list = new CAdminList($tableId, $sort);
$action = $request->getPost('studio_action');
if ($request->isPost() && $right >= 'W' && check_bitrix_sessid()
    && in_array($action, $isSlots ? ['close', 'open'] : ['delete'], true)) {
    if (Studio::manage((int)$request->getPost('studio_id'), $action)) {
        LocalRedirect($APPLICATION->GetCurPage() . '?lang=' . LANGUAGE_ID);
    }
    $list->AddGroupError('Операция недоступна. Проверьте, нет ли записи на это время.');
}
$data = Studio::data(false);
$filter = [];
if ($isSlots) {
    $list->InitFilter(['find_lak_master', 'find_lak_date']);
    if ((int)($find_lak_master ?? 0) > 0) {
        $filter['=MASTER_ID'] = (int)$find_lak_master;
    }
    if (!empty($find_lak_date)) {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', (string)$find_lak_date);
        if ($date && $date->format('Y-m-d') === $find_lak_date) {
            $filter['>=STARTS_AT'] = new DateTime($find_lak_date, '!Y-m-d');
            $filter['<STARTS_AT'] = (clone $filter['>=STARTS_AT'])->add('1 day');
        } else {
            $filter['=ID'] = -1;
        }
    }
}
$fields = ['ID' => 'ID', 'MASTER' => 'Мастер', 'START' => 'Дата и время']
    + ($isSlots ? ['FINISH' => 'До', 'STATE' => 'Состояние'] : [
        'SERVICE' => 'Услуга', 'NAME' => 'Имя', 'PHONE' => 'Телефон', 'CONSENT_AT' => 'Согласие получено',
    ]);
$headers = [];
foreach ($fields as $key => $title) {
    $headers[] = ['id' => $key, 'content' => $title, 'default' => true];
}
$list->AddHeaders($headers);
$entity = $isSlots ? SlotTable::class : EntryTable::class;
$result = $entity::getList([
    'select' => $isSlots ? ['*', 'RESERVED' => 'ENTRY.ID'] :
        ['*', 'MASTER_ID' => 'SLOT.MASTER_ID', 'STARTS_AT' => 'SLOT.STARTS_AT'],
    'filter' => $filter,
    'order' => $isSlots ? ['STARTS_AT' => 'ASC', 'MASTER_ID' => 'ASC'] : ['ID' => 'DESC'],
]);
$cursor = new CAdminResult($result, $tableId);
$cursor->NavStart(30);
$list->NavText($cursor->GetNavPrint('Записи'));
while ($item = $cursor->Fetch()) {
    $id = (int)$item['ID'];
    $item['MASTER'] = $data['masters'][$item['MASTER_ID']]['NAME'] ?? '#' . $item['MASTER_ID'];
    $item['START'] = $item['STARTS_AT']->format('d.m.Y H:i');
    $actions = [];
    if ($isSlots) {
        $item['FINISH'] = $item['ENDS_AT']->format('H:i');
        $closed = $item['CLOSED'] === 'Y';
        $item['STATE'] = $item['RESERVED'] ? 'Запись №' . (int)$item['RESERVED'] : ($closed ? 'Закрыт' : 'Открыт');
        if (!$item['RESERVED']) {
            $actions[$closed ? 'open' : 'close'] = $closed ? 'Открыть' : 'Закрыть';
        }
    } else {
        $item['SERVICE'] = $data['services'][$item['SERVICE_ID']]['NAME'] ?? '#' . $item['SERVICE_ID'];
        $item['CONSENT_AT'] = $item['CONSENT_AT']->format('d.m.Y H:i:s');
        $actions['delete'] = 'Удалить заявку';
    }
    $row = $list->AddRow($id, []);
    foreach ($fields as $key => $_) {
        $row->AddViewField($key, htmlspecialcharsbx((string)$item[$key]));
    }
    if ($right >= 'W') {
        $menu = [];
        foreach ($actions as $op => $text) {
            $menu[] = ['TEXT' => $text, 'ACTION' => "lakChange($id,'$op')"];
        }
        $row->AddActions($menu);
    }
}
$list->CheckListMode();
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';
if ($isSlots):
    $filterUi = new CAdminFilter($tableId . '_filter', ['Мастер', 'Дата']);
?>
<form name="find_form" method="get" action="<?=$APPLICATION->GetCurPage()?>">
<?php $filterUi->Begin(); ?>
<tr><td>Мастер</td><td><select name="find_lak_master"><option value="">Все</option>
<?php foreach ($data['masters'] as $id => $master): ?>
<option value="<?=(int)$id?>" <?=(int)($find_lak_master ?? 0) === (int)$id ? 'selected' : ''?>><?=htmlspecialcharsbx($master['NAME'])?></option>
<?php endforeach; ?>
</select></td></tr>
<tr><td>Дата</td><td><input type="date" name="find_lak_date" value="<?=htmlspecialcharsbx((string)($find_lak_date ?? ''))?>"></td></tr>
<?php
$filterUi->Buttons(['table_id' => $tableId, 'url' => $APPLICATION->GetCurPage(), 'form' => 'find_form']);
$filterUi->End();
?>
</form>
<?php endif; ?>
<?php if ($right >= 'W'): ?>
<form method="post" id="lak-change">
    <?=bitrix_sessid_post()?>
    <input type="hidden" name="studio_action"><input type="hidden" name="studio_id">
</form>
<script>
function lakChange(id, op) {
    if (op === 'delete' && !confirm('Удалить заявку и освободить время?')) return;
    const form = document.getElementById('lak-change');
    form.studio_id.value = id;
    form.studio_action.value = op;
    form.submit();
}
</script>
<?php endif;
$list->DisplayList();
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
