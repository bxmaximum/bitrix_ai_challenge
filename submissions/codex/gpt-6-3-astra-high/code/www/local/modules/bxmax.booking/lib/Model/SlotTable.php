<?php
declare(strict_types=1);

namespace Bxmax\Booking\Model;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\{IntegerField, DatetimeField, BooleanField};
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

final class SlotTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'bxmax_booking_slot';
    }

    public static function getMap(): array
    {
        return [
            (new IntegerField('ID'))->configurePrimary()->configureAutocomplete(),
            (new IntegerField('MASTER_ID'))->configureRequired(),
            (new DatetimeField('STARTS_AT'))->configureUseTimezone(false)->configureRequired(),
            (new DatetimeField('ENDS_AT'))->configureUseTimezone(false)->configureRequired(),
            (new BooleanField('CLOSED'))->configureValues('N', 'Y')->configureDefaultValue('N'),
            new Reference('ENTRY', EntryTable::class, Join::on('this.ID', 'ref.SLOT_ID')),
        ];
    }
}
