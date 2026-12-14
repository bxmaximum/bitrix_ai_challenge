<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

/** @var array $arResult */
/** @var string $templateFolder */

if (empty($arResult['AVAILABLE']))
{
    return;
}

$services = $arResult['SERVICES'];
$masters = $arResult['MASTERS'];
?>
<link rel="stylesheet" href="<?= htmlspecialcharsbx($templateFolder) ?>/style.css">
<div class="booking__inner">
    <form class="booking-form" id="booking-form" novalidate>
        <fieldset class="booking-form__step">
            <legend><span class="booking-form__num">01</span> Услуга и мастер</legend>
            <div class="booking-form__row">
                <div class="field">
                    <label for="booking-service">Услуга</label>
                    <select id="booking-service" name="serviceId" required>
                        <option value="">Выберите услугу</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?= (int)$service['id'] ?>"
                                    data-duration="<?= (int)$service['duration'] ?>">
                                <?= htmlspecialcharsbx($service['name']) ?>
                                — <?= htmlspecialcharsbx(number_format((int)$service['price'], 0, '.', ' ')) ?> ₽
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="booking-master">Мастер</label>
                    <select id="booking-master" name="masterId" required>
                        <option value="">Выберите мастера</option>
                        <?php foreach ($masters as $index => $master): ?>
                            <option value="<?= (int)$master['id'] ?>"<?= $index === 0 ? ' selected' : '' ?>>
                                <?= htmlspecialcharsbx($master['name']) ?>
                                <?php if ($master['specialization'] !== ''): ?>
                                    — <?= htmlspecialcharsbx($master['specialization']) ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </fieldset>

        <fieldset class="booking-form__step">
            <legend><span class="booking-form__num">02</span> Свободное время</legend>
            <div class="slots" id="booking-slots"
                 data-api-list="/bitrix/services/main/ajax.php?action=bxmax:booking.Api.Slots.list">
                <div class="slots__toolbar">
                    <button type="button" class="icon-btn" id="week-prev" aria-label="Предыдущая неделя">←</button>
                    <p class="slots__range" id="week-label" aria-live="polite">&nbsp;</p>
                    <button type="button" class="icon-btn" id="week-next" aria-label="Следующая неделя">→</button>
                </div>
                <div class="slots__days" id="days" role="group" aria-label="Дни недели"></div>
                <div class="slots__list" id="slot-list" role="listbox" aria-label="Слоты выбранного дня"></div>
                <p class="slots__empty" id="slots-empty" role="status" hidden></p>
            </div>
            <input type="hidden" name="slotId" id="booking-slot-id" value="">
        </fieldset>

        <fieldset class="booking-form__step">
            <legend><span class="booking-form__num">03</span> Контакты</legend>
            <div class="booking-form__row">
                <div class="field">
                    <label for="booking-name">Имя</label>
                    <input type="text" id="booking-name" name="name" autocomplete="name"
                           maxlength="255" placeholder="Как к вам обращаться" required>
                </div>
                <div class="field">
                    <label for="booking-phone">Телефон</label>
                    <input type="tel" id="booking-phone" name="phone" autocomplete="tel"
                           inputmode="tel" maxlength="64" placeholder="+7 (900) 000-00-00" required>
                </div>
            </div>
            <div class="field field--checkbox">
                <input type="checkbox" id="booking-consent" name="consent" value="1" required>
                <label for="booking-consent">Согласен(на) на обработку персональных данных</label>
            </div>
        </fieldset>

        <p class="booking-form__message" id="booking-message" role="status" aria-live="polite"></p>
        <div class="booking-form__submit">
            <button type="submit" class="btn btn--solid" id="booking-submit">Записаться</button>
            <p class="booking-form__note">Подтвердим запись по телефону в течение 15 минут</p>
        </div>
    </form>

    <div class="booking-success" id="booking-success" role="status" aria-live="polite" tabindex="-1" hidden>
        <p class="eyebrow">Запись подтверждена</p>
        <h3>Спасибо, <span id="success-name"></span>!</h3>
        <p>Мы ждём вас в студии. Детали записи:</p>
        <dl class="booking-success__details">
            <div>
                <dt>Услуга</dt>
                <dd id="success-service"></dd>
            </div>
            <div>
                <dt>Мастер</dt>
                <dd id="success-master"></dd>
            </div>
            <div>
                <dt>Дата и время</dt>
                <dd id="success-time"></dd>
            </div>
            <div>
                <dt>Телефон</dt>
                <dd id="success-phone"></dd>
            </div>
        </dl>
        <p class="booking-success__id">Номер заявки: <span id="success-id"></span></p>
        <button type="button" class="btn btn--outline" id="booking-again">Записаться ещё</button>
    </div>
</div>
<script src="<?= htmlspecialcharsbx($templateFolder) ?>/script.js" defer></script>
