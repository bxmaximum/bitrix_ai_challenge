<?php

declare(strict_types=1);

namespace Bxmax\Booking\Infrastructure\Controller\Api;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\ActionFilter\Attribute\Rule\DisablePrefilters;
use Bitrix\Main\Engine\ActionFilter\Attribute\Rule\EnablePrefilters;
use Bitrix\Main\Engine\Controller;
use Bxmax\Booking\Internals\Service\BookingService;

final class Bookings extends Controller
{
    #[DisablePrefilters([ActionFilter\Authentication::class, ActionFilter\HttpMethod::class])]
    #[EnablePrefilters([
        new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
    ])]
    public function createAction(BookingService $bookingService): ?array
    {
        $input = $this->extractInput();

        $slotId = (int)($input['slotId'] ?? 0);
        $serviceId = (int)($input['serviceId'] ?? 0);
        $name = is_scalar($input['name'] ?? null) ? (string)$input['name'] : '';
        $phone = is_scalar($input['phone'] ?? null) ? (string)$input['phone'] : '';
        $consent = $this->parseConsent($input['consent'] ?? null);
        $siteId = defined('SITE_ID') && is_string(SITE_ID) && SITE_ID !== '' ? SITE_ID : 's1';

        $result = $bookingService->createBooking(
            $slotId,
            $serviceId,
            $name,
            $phone,
            $consent,
            $siteId,
        );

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
        $data = $request->getPostList()->toArray();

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

    private function parseConsent(mixed $raw): bool
    {
        if (is_bool($raw))
        {
            return $raw;
        }
        if (is_int($raw))
        {
            return $raw === 1;
        }
        if (is_string($raw))
        {
            return in_array(mb_strtolower(trim($raw)), ['1', 'true', 'y', 'yes', 'on'], true);
        }

        return false;
    }
}
