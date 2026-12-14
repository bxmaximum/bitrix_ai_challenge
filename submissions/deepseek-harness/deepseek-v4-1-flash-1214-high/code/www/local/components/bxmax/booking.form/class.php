<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

\Bitrix\Main\Loader::includeModule('bxmax.booking');
class_exists(\Bxmax\Booking\Infrastructure\Component\BookingFormComponent::class);
