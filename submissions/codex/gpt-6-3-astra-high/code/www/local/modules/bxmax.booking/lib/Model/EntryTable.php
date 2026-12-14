<?php
declare(strict_types=1);

namespace Bxmax\Booking\Model;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\{IntegerField, StringField, DatetimeField};
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

final class EntryTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'bxmax_booking_entry';
    }

    public static function getMap(): array
    {
        return [
            (new IntegerField('ID'))->configurePrimary()->configureAutocomplete(),
            (new IntegerField('SLOT_ID'))->configureRequired(),
            (new IntegerField('SERVICE_ID'))->configureRequired(),
            (new StringField('NAME'))->configureSize(100)->configureRequired(),
            (new StringField('PHONE'))->configureSize(24)->configureRequired(),
            (new DatetimeField('CONSENT_AT'))->configureUseTimezone(false)->configureRequired(),
            new Reference('SLOT', SlotTable::class, Join::on('this.SLOT_ID', 'ref.ID')),
        ];
    }
}
