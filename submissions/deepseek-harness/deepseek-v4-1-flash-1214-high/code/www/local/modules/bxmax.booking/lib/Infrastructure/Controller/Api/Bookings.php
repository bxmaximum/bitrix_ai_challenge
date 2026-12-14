<?php

declare(strict_types=1);

namespace Bxmax\Booking\Infrastructure\Controller\Api;

use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\Controller;
use Bxmax\Booking\Internals\Service\BookingService;

final class Bookings extends Controller
{
    public function configureActions(): array
    {
        return [
            'create' => [
                '-prefilters' => [
                    Authentication::class,
                    Csrf::class,
                ],
            ],
        ];
    }

    public function createAction(
        BookingService $bookings,
        $slotId = 0,
        $serviceId = 0,
        $name = '',
        $phone = '',
        $consent = '',
    ): ?array {
        $result = $bookings->create($slotId, $serviceId, $name, $phone, $consent);
        if (!$result->isSuccess()) {
            $this->addErrors($result->getErrors());

            return null;
        }

        return $result->getData();
    }
}
