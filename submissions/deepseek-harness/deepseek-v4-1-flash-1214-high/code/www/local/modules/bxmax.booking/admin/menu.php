<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    return false;
}

global $APPLICATION;

if (!$APPLICATION || $APPLICATION->GetGroupRight('bxmax.booking') < 'R')
{
    return false;
}

return [
    'parent_menu' => 'global_menu_services',
    'section' => 'laktochka',
    'sort' => 500,
    'text' => 'Лак&Точка',
    'icon' => 'sys_menu_icon',
    'page_icon' => 'sys_page_icon',
    'items_id' => 'bxmax_booking',
    'items' => [
        [
            'text' => 'Заявки на запись',
            'title' => 'Список заявок онлайн-записи',
            'url' => 'bxmax_booking_entries.php?lang=' . LANGUAGE_ID,
            'more_url' => ['bxmax_booking_entries.php'],
        ],
        [
            'text' => 'Слоты расписания',
            'title' => 'Слоты мастеров и их доступность',
            'url' => 'bxmax_booking_slots.php?lang=' . LANGUAGE_ID,
            'more_url' => ['bxmax_booking_slots.php'],
        ],
    ],
];
