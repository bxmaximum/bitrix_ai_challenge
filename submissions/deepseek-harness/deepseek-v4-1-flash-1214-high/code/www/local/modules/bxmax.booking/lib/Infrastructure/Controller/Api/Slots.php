<?php

declare(strict_types=1);

namespace Bxmax\Booking\Infrastructure\Controller\Api;

use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\Controller;
use Bxmax\Booking\Internals\Service\SlotService;

final class Slots extends Controller
{
    public function configureActions(): array
    {
        return [
            'list' => [
                '-prefilters' => [
                    Authentication::class,
                    Csrf::class,
                ],
            ],
        ];
    }

    public function listAction(SlotService $slots, $masterId = 0, $weekStart = ''): ?array
    {
        $result = $slots->getForWeek($masterId, $weekStart);
        if (!$result->isSuccess()) {
            $this->addErrors($result->getErrors());

            return null;
        }

        return $result->getData();
    }
}
