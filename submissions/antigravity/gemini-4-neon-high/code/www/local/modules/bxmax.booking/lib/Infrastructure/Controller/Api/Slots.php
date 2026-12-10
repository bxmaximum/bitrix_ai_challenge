<?php

declare(strict_types=1);

namespace Bxmax\Booking\Infrastructure\Controller\Api;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\ActionFilter\Attribute\Rule\DisablePrefilters;
use Bitrix\Main\Engine\ActionFilter\Attribute\Rule\EnablePrefilters;
use Bitrix\Main\Engine\Controller;
use Bxmax\Booking\Internals\Service\SlotService;

final class Slots extends Controller
{
    #[DisablePrefilters([ActionFilter\Authentication::class, ActionFilter\Csrf::class, ActionFilter\HttpMethod::class])]
    #[EnablePrefilters([
        new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET, ActionFilter\HttpMethod::METHOD_POST]),
        new ActionFilter\CloseSession(),
    ])]
    public function listAction(SlotService $slotService): ?array
    {
        $input = $this->extractInput();
        $masterId = (int)($input['masterId'] ?? 0);
        $weekStart = is_scalar($input['weekStart'] ?? null) ? (string)$input['weekStart'] : '';

        $result = $slotService->getWeekSlots($masterId, $weekStart);
        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());

            return null;
        }

        return $result->getData();
    }

    /**
     * @return array<string, mixed>
     */
    private function extractInput(): array
    {
        $request = $this->getRequest();
        $data = array_merge(
            $request->getQueryList()->toArray(),
            $request->getPostList()->toArray()
        );

        $contentType = (string)$request->getHeader('Content-Type');
        if (stripos($contentType, 'application/json') !== false)
        {
            $raw = file_get_contents('php://input');
            if (is_string($raw) && $raw !== '')
            {
                $decoded = json_decode($raw, true);
                if (is_array($decoded))
                {
                    $data = array_merge($data, $decoded);
                }
            }
        }

        return $data;
    }
}
