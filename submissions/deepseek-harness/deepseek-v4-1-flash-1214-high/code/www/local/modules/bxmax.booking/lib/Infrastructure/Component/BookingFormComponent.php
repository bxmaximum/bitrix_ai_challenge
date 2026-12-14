<?php

declare(strict_types=1);

namespace Bxmax\Booking\Infrastructure\Component;

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bxmax\Booking\Internals\Contract\Service\CatalogInterface;

final class BookingFormComponent extends \CBitrixComponent
{
    public function onPrepareComponentParams($arParams): array
    {
        return is_array($arParams) ? $arParams : [];
    }

    public function executeComponent(): void
    {
        $this->arResult['AVAILABLE'] = Loader::includeModule('bxmax.booking');
        $this->arResult['SERVICES'] = [];
        $this->arResult['MASTERS'] = [];

        if ($this->arResult['AVAILABLE'])
        {
            $catalog = ServiceLocator::getInstance()->get(CatalogInterface::class);
            $this->arResult['SERVICES'] = $catalog->getServices();
            $this->arResult['MASTERS'] = $catalog->getMasters();
        }

        $this->includeComponentTemplate();
    }
}
