<?php
declare(strict_types=1);

use Bxmax\Booking\Service\Studio;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

final class LakBookingComponent extends CBitrixComponent
{
    public function executeComponent(): void
    {
        if (\Bitrix\Main\Loader::includeModule('bxmax.booking')) {
            $this->arResult = Studio::data();
            $this->arResult['today'] = date('Y-m-d');
            $this->includeComponentTemplate();
        }
    }
}
