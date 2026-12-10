<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Mail\Event;
use Bitrix\Main\Type\DateTime;

final class NotificationService
{
    public const EVENT_NAME = 'BXMAX_BOOKING_NEW';

    public function notifyNewBooking(
        int $bookingId,
        string $masterName,
        string $serviceName,
        int $servicePrice,
        DateTime $startsAt,
        DateTime $endsAt,
        string $clientName,
        string $clientPhone,
        DateTime $consentAt,
        string $siteId = 's1',
    ): void {
        $adminEmail = trim((string)Option::get('bxmax.booking', 'admin_email', ''));
        if ($adminEmail === '' || !check_email($adminEmail))
        {
            $adminEmail = trim((string)Option::get('main', 'email_from', 'admin@laktochka.ru'));
        }
        if ($adminEmail === '' || !check_email($adminEmail))
        {
            $adminEmail = 'admin@laktochka.ru';
        }

        $slotRange = $startsAt->format('d.m.Y H:i') . '–' . $endsAt->format('H:i');

        Event::send([
            'EVENT_NAME' => self::EVENT_NAME,
            'LID' => $siteId !== '' ? $siteId : 's1',
            'C_FIELDS' => [
                'EMAIL_TO' => $this->stripHeaderBreaks($adminEmail),
                'BOOKING_ID' => (string)$bookingId,
                'MASTER_NAME' => $this->stripHeaderBreaks($masterName),
                'SERVICE_NAME' => $this->stripHeaderBreaks($serviceName),
                'SERVICE_PRICE' => number_format($servicePrice, 0, '.', ' ') . ' ₽',
                'SLOT_DATETIME' => $slotRange,
                'CLIENT_NAME' => $this->stripHeaderBreaks($clientName),
                'CLIENT_PHONE' => $this->stripHeaderBreaks($clientPhone),
                'CONSENT_AT' => $consentAt->format('d.m.Y H:i:s'),
            ],
        ]);
    }

    private function stripHeaderBreaks(string $value): string
    {
        return trim(str_replace(["\r", "\n"], ' ', $value));
    }
}
