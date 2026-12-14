<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Model;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;

final class SlotTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'bxmax_booking_slot';
    }

    public static function getMap(): array
    {
        return [
            'ID' => new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            'MASTER_ID' => new IntegerField('MASTER_ID', [
                'required' => true,
            ]),
            'STARTS_AT' => new DatetimeField('STARTS_AT', [
                'required' => true,
            ]),
            'ENDS_AT' => new DatetimeField('ENDS_AT', [
                'required' => true,
            ]),
            'CLOSED' => new StringField('CLOSED', [
                'required' => true,
                'default_value' => 'N',
                'size' => 1,
            ]),
        ];
    }
}
