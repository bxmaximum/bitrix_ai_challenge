<?php
declare(strict_types=1);

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}
?>
<form class="reservation" data-today="<?=$arResult['today']?>" method="post">
    <?=bitrix_sessid_post()?>
    <div class="choices">
    <?php foreach (['services' => ['serviceId', 'Услуга'], 'masters' => ['masterId', 'Мастер']] as $key => [$field, $label]): ?>
        <div><label for="<?=$field?>"><?=$label?></label>
        <select id="<?=$field?>" name="<?=$field?>" required>
            <?php foreach ($arResult[$key] as $item): ?>
                <option value="<?=(int)$item['ID']?>"><?=htmlspecialcharsbx($item['NAME'])?><?=isset($item['COST']) ? ' · ' . (int)$item['COST'] . ' ₽' : ''?></option>
            <?php endforeach; ?>
        </select></div>
    <?php endforeach; ?>
    </div>
    <div class="calendar">
        <div class="week"><button type="button" aria-label="Предыдущая неделя">←</button>
            <strong aria-live="polite"></strong>
            <button type="button" aria-label="Следующая неделя">→</button></div>
        <div class="days" role="group" aria-label="День визита"></div>
        <p id="hint">Время московское. Зачёркнутые часы заняты.</p>
        <div class="hours" role="listbox" aria-label="Время визита" aria-describedby="hint"></div>
    </div>
    <div class="personal">
        <label for="client">Имя</label><input name="name" id="client" autocomplete="given-name" required minlength="2" maxlength="100">
        <label for="phone">Телефон</label><input name="phone" id="phone" type="tel" autocomplete="tel" required maxlength="23" placeholder="+7 900 000-00-00">
        <label class="agree" for="consent"><input type="checkbox" name="consent" id="consent" value="1" required>Согласен на обработку имени и телефона студией «Лак&amp;Точка» для записи и связи по поводу визита.</label>
        <button type="submit" class="solid">Записаться</button>
    </div>
    <div class="feedback" role="status" aria-live="polite" tabindex="-1"></div>
</form>
<div class="confirmed" role="status" tabindex="-1" hidden>
    <h3>Вы записаны</h3><p></p><a class="line" href="#contacts">Как добраться</a>
    <button type="button" class="line">Новая запись</button>
</div>
