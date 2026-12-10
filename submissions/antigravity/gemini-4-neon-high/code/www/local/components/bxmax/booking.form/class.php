<?php

declare(strict_types=1);

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;
use Bxmax\Booking\Internals\Service\SlotService;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

final class BxmaxBookingFormComponent extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams): array
    {
        $arParams['PREFILL_SERVICE_ID'] = (int)($arParams['PREFILL_SERVICE_ID'] ?? 0);
        $arParams['PREFILL_MASTER_ID'] = (int)($arParams['PREFILL_MASTER_ID'] ?? 0);

        return $arParams;
    }

    public function executeComponent(): void
    {
        if (!Loader::includeModule('bxmax.booking'))
        {
            return;
        }

        /** @var CatalogRepositoryInterface $catalog */
        $catalog = ServiceLocator::getInstance()->get(CatalogRepositoryInterface::class);
        /** @var SlotService $slotService */
        $slotService = ServiceLocator::getInstance()->get(SlotService::class);

        $services = $catalog->getActiveServices();
        $masters = $catalog->getActiveMasters();

        $tz = new \DateTimeZone(date_default_timezone_get() ?: 'Europe/Moscow');
        $today = new \DateTimeImmutable('today', $tz);
        $isoDay = (int)$today->format('N');
        $monday = $isoDay === 1 ? $today : $today->modify(sprintf('-%d days', $isoDay - 1));
        $weekStart = $monday->format('Y-m-d');

        $selectedServiceId = $this->arParams['PREFILL_SERVICE_ID'] > 0
            ? $this->arParams['PREFILL_SERVICE_ID']
            : ($services[0]['id'] ?? 0);

        $selectedMasterId = $this->arParams['PREFILL_MASTER_ID'] > 0
            ? $this->arParams['PREFILL_MASTER_ID']
            : ($masters[0]['id'] ?? 0);

        $initialSlots = [];
        if ($selectedMasterId > 0)
        {
            $slotsResult = $slotService->getWeekSlots($selectedMasterId, $weekStart);
            if ($slotsResult->isSuccess())
            {
                $data = $slotsResult->getData();
                $initialSlots = is_array($data['slots'] ?? null) ? $data['slots'] : [];
            }
        }

        $this->arResult = [
            'SERVICES' => $services,
            'MASTERS' => $masters,
            'SELECTED_SERVICE_ID' => $selectedServiceId,
            'SELECTED_MASTER_ID' => $selectedMasterId,
            'WEEK_START' => $weekStart,
            'TODAY' => $today->format('Y-m-d'),
            'INITIAL_SLOTS' => $initialSlots,
            'SESSID' => bitrix_sessid(),
            'API_SLOTS_URL' => '/bitrix/services/main/ajax.php?action=bxmax:booking.Api.Slots.list',
            'API_BOOKING_URL' => '/bitrix/services/main/ajax.php?action=bxmax:booking.Api.Bookings.create',
        ];

        $this->includeComponentTemplate();
    }
}
