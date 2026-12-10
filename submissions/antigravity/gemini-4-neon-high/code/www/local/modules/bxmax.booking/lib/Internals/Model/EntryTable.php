<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Model;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\Type\DateTime;

final class EntryTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'bxmax_booking_entry';
    }

    public static function getMap(): array
    {
        return [
            (new IntegerField('ID'))
                ->configurePrimary()
                ->configureAutocomplete(),
            (new IntegerField('SLOT_ID'))
                ->configureRequired(),
            (new IntegerField('SERVICE_ID'))
                ->configureRequired(),
            (new StringField('NAME'))
                ->configureRequired()
                ->configureSize(255)
                ->addValidator(new LengthValidator(1, 255)),
            (new StringField('PHONE'))
                ->configureRequired()
                ->configureSize(64)
                ->addValidator(new LengthValidator(5, 64)),
            (new DatetimeField('CONSENT_AT'))
                ->configureRequired(),
            (new DatetimeField('CREATED_AT'))
                ->configureDefaultValue(static fn (): DateTime => new DateTime()),
            (new Reference(
                'SLOT',
                SlotTable::class,
                Join::on('this.SLOT_ID', 'ref.ID')
            ))->configureJoinType(Join::TYPE_LEFT),
        ];
    }
}
