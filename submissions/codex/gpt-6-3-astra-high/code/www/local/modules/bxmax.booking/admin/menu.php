<?php
declare(strict_types=1);
if (!defined('B_PROLOG_INCLUDED') || $APPLICATION->GetGroupRight('bxmax.booking') < 'R') {
    return false;
}
return [
    'parent_menu' => 'global_menu_services', 'section' => 'bxmax.booking',
    'sort' => 250, 'text' => 'Лак&Точка', 'title' => 'Запись в студию',
    'items_id' => 'menu_bxmax_booking', 'icon' => 'calendar_menu_icon',
    'items' => [
        ['text' => 'Заявки', 'url' => 'bxmax_entries.php?lang=' . LANGUAGE_ID],
        ['text' => 'Расписание', 'url' => 'bxmax_slots.php?lang=' . LANGUAGE_ID],
    ],
];
