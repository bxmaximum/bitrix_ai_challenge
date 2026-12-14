<?php
declare(strict_types=1);

namespace Bxmax\Booking\Service;

use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Repository\{Catalog, Schedule};

final class Studio
{
    public static function data(bool $active = true): array
    {
        $catalog = new Catalog();
        return [
            'services' => $catalog->items('services', $active),
            'masters' => $catalog->items('masters', $active),
        ];
    }

    public static function replenish(): string
    {
        $schedule = new Schedule();
        foreach (array_keys((new Catalog())->items('masters')) as $id) {
            $schedule->ensureDayRange((int)$id, (new DateTime())->setTime(0, 0));
        }
        return '\\Bxmax\\Booking\\Service\\Studio::replenish();';
    }

    public static function manage(int $id, string $action): bool
    {
        global $APPLICATION;
        if ($APPLICATION->GetGroupRight('bxmax.booking') < 'W'
            || !in_array($action, ['delete', 'open', 'close'], true) || $id <= 0) {
            return false;
        }
        $schedule = new Schedule();
        return $schedule->transaction(fn() => $schedule->change($id, $action));
    }
}
