<?php

declare(strict_types=1);

use Bitrix\Main\Text\HtmlFilter;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

/** @var array<string, mixed> $arResult */
/** @var string $templateFolder */

$services = is_array($arResult['SERVICES'] ?? null) ? $arResult['SERVICES'] : [];
$masters = is_array($arResult['MASTERS'] ?? null) ? $arResult['MASTERS'] : [];
$selectedServiceId = (int)($arResult['SELECTED_SERVICE_ID'] ?? 0);
$selectedMasterId = (int)($arResult['SELECTED_MASTER_ID'] ?? 0);
$weekStart = (string)($arResult['WEEK_START'] ?? date('Y-m-d'));
$initialSlots = is_array($arResult['INITIAL_SLOTS'] ?? null) ? $arResult['INITIAL_SLOTS'] : [];

$configJson = json_encode([
    'services' => $services,
    'masters' => $masters,
    'selectedServiceId' => $selectedServiceId,
    'selectedMasterId' => $selectedMasterId,
    'weekStart' => $weekStart,
    'today' => (string)($arResult['TODAY'] ?? date('Y-m-d')),
    'initialSlots' => $initialSlots,
    'sessid' => (string)($arResult['SESSID'] ?? ''),
    'apiSlotsUrl' => (string)($arResult['API_SLOTS_URL'] ?? '/bitrix/services/main/ajax.php?action=bxmax:booking.Api.Slots.list'),
    'apiBookingUrl' => (string)($arResult['API_BOOKING_URL'] ?? '/bitrix/services/main/ajax.php?action=bxmax:booking.Api.Bookings.create'),
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<div
    class="booking-shell"
    data-booking-widget
    data-booking-config="<?= HtmlFilter::encode((string)$configJson) ?>"
>
    <div class="booking-head">
        <div class="booking-head__left">
            <span class="pill-tag pill-tag--ink">Онлайн-запись</span>
            <h2 class="section-heading" id="booking-title">
                Выберите <em>удобное время</em>
            </h2>
        </div>
        <p class="booking-head__hint">
            Свободные слоты обновляются в реальном времени. Запись подтверждается мгновенно без звонков и ожидания.
        </p>
    </div>

    <div class="booking-layout">
        <div class="booking-steps">
            <div class="booking-step">
                <div class="booking-step__header">
                    <div>
                        <p class="booking-step__label">Шаг 01</p>
                        <h3 class="booking-step__title" id="booking-services-label">Выберите услугу</h3>
                    </div>
                </div>
                <div class="booking-services" role="group" aria-labelledby="booking-services-label" data-services-list>
                    <?php foreach ($services as $service): ?>
                        <?php $isSelected = (int)$service['id'] === $selectedServiceId; ?>
                        <button
                            type="button"
                            class="booking-choice<?= $isSelected ? ' is-selected' : '' ?>"
                            data-service-id="<?= (int)$service['id'] ?>"
                            aria-pressed="<?= $isSelected ? 'true' : 'false' ?>"
                        >
                            <span class="booking-choice__name"><?= HtmlFilter::encode((string)$service['name']) ?></span>
                            <span class="booking-choice__meta">
                                <?= number_format((int)$service['price'], 0, '.', ' ') ?> ₽ · <?= (int)$service['duration'] ?> мин
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="booking-step">
                <div class="booking-step__header">
                    <div>
                        <p class="booking-step__label">Шаг 02</p>
                        <h3 class="booking-step__title" id="booking-masters-label">Выберите мастера</h3>
                    </div>
                </div>
                <div class="booking-masters" role="group" aria-labelledby="booking-masters-label" data-masters-list>
                    <?php foreach ($masters as $master): ?>
                        <?php $isSelected = (int)$master['id'] === $selectedMasterId; ?>
                        <button
                            type="button"
                            class="booking-master<?= $isSelected ? ' is-selected' : '' ?>"
                            data-master-id="<?= (int)$master['id'] ?>"
                            aria-pressed="<?= $isSelected ? 'true' : 'false' ?>"
                        >
                            <?php if (!empty($master['photo'])): ?>
                                <img
                                    src="<?= HtmlFilter::encode((string)$master['photo']) ?>"
                                    alt="Мастер <?= HtmlFilter::encode((string)$master['name']) ?>"
                                    class="booking-master__avatar"
                                    width="48"
                                    height="48"
                                    loading="lazy"
                                >
                            <?php endif; ?>
                            <span>
                                <span class="booking-master__name"><?= HtmlFilter::encode((string)$master['name']) ?></span>
                                <span class="booking-master__spec"><?= HtmlFilter::encode((string)$master['specialization']) ?></span>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="booking-step">
                <div class="booking-step__header">
                    <div>
                        <p class="booking-step__label">Шаг 03</p>
                        <h3 class="booking-step__title" id="booking-slots-label">Дата и время визита</h3>
                    </div>
                    <div class="week-nav" aria-label="Переключение недель расписания">
                        <button
                            type="button"
                            class="week-nav__btn"
                            data-week-prev
                            aria-label="Предыдущая неделя"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M15 18l-6-6 6-6"></path>
                            </svg>
                        </button>
                        <span class="week-nav__range" data-week-label aria-live="polite"></span>
                        <button
                            type="button"
                            class="week-nav__btn"
                            data-week-next
                            aria-label="Следующая неделя"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M9 18l6-6-6-6"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="slots-legend" aria-hidden="true">
                    <span><span class="slots-legend__dot slots-legend__dot--free"></span>Свободно</span>
                    <span><span class="slots-legend__dot slots-legend__dot--selected"></span>Выбрано</span>
                    <span><span class="slots-legend__dot slots-legend__dot--taken"></span>Занято</span>
                </div>

                <div
                    class="slots-week-grid"
                    role="listbox"
                    aria-labelledby="booking-slots-label"
                    aria-busy="false"
                    data-slots-grid
                ></div>
            </div>
        </div>

        <div class="booking-form-card">
            <div data-form-panel>
                <p class="booking-step__label">Шаг 04</p>
                <h3 class="booking-step__title" style="margin-bottom: 1.15rem;">Ваши контакты</h3>

                <div class="booking-summary" aria-label="Детали выбранной записи">
                    <div class="booking-summary__row">
                        <span class="booking-summary__key">Услуга</span>
                        <span class="booking-summary__val" data-summary-service>—</span>
                    </div>
                    <div class="booking-summary__row">
                        <span class="booking-summary__key">Мастер</span>
                        <span class="booking-summary__val" data-summary-master>—</span>
                    </div>
                    <div class="booking-summary__row">
                        <span class="booking-summary__key">Время</span>
                        <span class="booking-summary__val" data-summary-slot>Выберите слот</span>
                    </div>
                    <div class="booking-summary__row">
                        <span class="booking-summary__key">Стоимость</span>
                        <span class="booking-summary__val" data-summary-price>—</span>
                    </div>
                </div>

                <form data-booking-form novalidate>
                    <div class="form-field">
                        <label class="form-label" for="bxmax-booking-name">Ваше имя</label>
                        <input
                            id="bxmax-booking-name"
                            name="name"
                            type="text"
                            class="form-input"
                            autocomplete="name"
                            placeholder="Например, Анна"
                            required
                            minlength="2"
                            maxlength="255"
                        >
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="bxmax-booking-phone">Телефон</label>
                        <input
                            id="bxmax-booking-phone"
                            name="phone"
                            type="tel"
                            class="form-input"
                            autocomplete="tel"
                            placeholder="+7 (999) 123-45-67"
                            required
                            maxlength="64"
                        >
                    </div>

                    <label class="form-consent" for="bxmax-booking-consent">
                        <input
                            id="bxmax-booking-consent"
                            name="consent"
                            type="checkbox"
                            value="1"
                            required
                        >
                        <span>Я даю согласие на обработку персональных данных для оформления записи и связи со студией «Лак&amp;Точка».</span>
                    </label>

                    <button type="submit" class="booking-submit" data-submit-btn>
                        <span data-submit-label>Подтвердить запись</span>
                        <span class="booking-submit__circle" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </span>
                    </button>

                    <div class="booking-status" role="status" aria-live="polite" data-booking-status></div>
                </form>
            </div>

            <div class="booking-success-card" data-success-panel hidden>
                <span class="pill-tag pill-tag--white">Запись подтверждена</span>
                <h3 class="booking-success-card__title">Ждём вас в «Лак&amp;Точка»</h3>
                <div role="status" aria-live="polite" data-success-message></div>
                <ul class="booking-success-card__details" data-success-details></ul>
                <button type="button" class="booking-success-card__reset" data-booking-reset>
                    Записаться ещё раз
                </button>
            </div>
        </div>
    </div>
</div>
<script src="<?= HtmlFilter::encode($templateFolder) ?>/script.js?v=1" defer></script>
