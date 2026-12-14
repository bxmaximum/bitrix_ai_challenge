<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Mail\Event;
use Bitrix\Main\Type\DateTime;

final class MailNotificationService
{
    public function sendNewBooking(
        int $bookingId,
        string $name,
        string $phone,
        string $serviceName,
        string $masterName,
        mixed $startsAt,
        mixed $endsAt,
        mixed $consentAt,
    ): void {
        try {
            $eventResult = Event::send([
                'EVENT_NAME' => 'BXMAX_BOOKING_NEW',
                'LID' => defined('SITE_ID') ? SITE_ID : 's1',
                'C_FIELDS' => [
                    'BOOKING_ID' => (string)$bookingId,
                    'NAME' => $name,
                    'PHONE' => $phone,
                    'SERVICE' => $serviceName,
                    'MASTER' => $masterName,
                    'SLOT_START' => $this->formatDateTime($startsAt),
                    'SLOT_END' => $this->formatDateTime($endsAt),
                    'CONSENT_AT' => $this->formatDateTime($consentAt),
                    'ADMIN_EMAIL' => (string)Option::get('bxmax.booking', 'admin_email', 'admin@laktochka.ru'),
                    'EMAIL_FROM' => (string)Option::get('main', 'email_from', 'admin@laktochka.ru'),
                ],
            ]);

            if (!$eventResult->isSuccess()) {
                error_log('[bxmax.booking] mail event failed: ' . implode('; ', $eventResult->getErrorMessages()));
            }
        } catch (\Throwable $exception) {
            error_log('[bxmax.booking] mail event exception: ' . $exception->getMessage());
        }
    }

    private function formatDateTime(mixed $value): string
    {
        if ($value instanceof DateTime) {
            return $value->format('d.m.Y H:i');
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('d.m.Y H:i');
        }

        try {
            return (new DateTime((string)$value, 'Y-m-d H:i:s'))->format('d.m.Y H:i');
        } catch (\Throwable $exception) {
            return (string)$value;
        }
    }
}
