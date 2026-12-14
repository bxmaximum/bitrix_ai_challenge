<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Model;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;

final class EntryTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'bxmax_booking_entry';
    }

    public static function getMap(): array
    {
        return [
            'ID' => new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            'SLOT_ID' => new IntegerField('SLOT_ID', [
                'required' => true,
                'unique' => true,
            ]),
            'SERVICE_ID' => new IntegerField('SERVICE_ID', [
                'required' => true,
            ]),
            'NAME' => new StringField('NAME', [
                'required' => true,
                'size' => 255,
            ]),
            'PHONE' => new StringField('PHONE', [
                'required' => true,
                'size' => 64,
            ]),
            'CONSENT_AT' => new DatetimeField('CONSENT_AT', [
                'required' => true,
            ]),
            'CONSENT' => new StringField('CONSENT', [
                'required' => true,
                'default_value' => 'Y',
                'size' => 1,
            ]),
        ];
    }
}
