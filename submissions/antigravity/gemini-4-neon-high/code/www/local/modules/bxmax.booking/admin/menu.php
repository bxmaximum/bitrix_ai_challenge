<?php

declare(strict_types=1);

use Bitrix\Main\Localization\Loc;

/** @var CMain $APPLICATION */

Loc::loadMessages(__FILE__);

if ($APPLICATION->GetGroupRight('bxmax.booking') < 'R')
{
    return false;
}

return [
    'parent_menu' => 'global_menu_services',
    'section' => 'bxmax_booking',
    'sort' => 250,
    'text' => Loc::getMessage('BXMAX_BOOKING_MENU_ROOT'),
    'title' => Loc::getMessage('BXMAX_BOOKING_MENU_ROOT_TITLE'),
    'icon' => 'sale_menu_icon_crm',
    'page_icon' => 'sale_page_icon_crm',
    'items_id' => 'menu_bxmax_booking',
    'items' => [
        [
            'text' => Loc::getMessage('BXMAX_BOOKING_MENU_ENTRIES'),
            'title' => Loc::getMessage('BXMAX_BOOKING_MENU_ENTRIES_TITLE'),
            'url' => 'bxmax_booking_entries.php?lang=' . LANGUAGE_ID,
            'more_url' => ['bxmax_booking_entries.php'],
        ],
        [
            'text' => Loc::getMessage('BXMAX_BOOKING_MENU_SLOTS'),
            'title' => Loc::getMessage('BXMAX_BOOKING_MENU_SLOTS_TITLE'),
            'url' => 'bxmax_booking_slots.php?lang=' . LANGUAGE_ID,
            'more_url' => ['bxmax_booking_slots.php'],
        ],
    ],
];
