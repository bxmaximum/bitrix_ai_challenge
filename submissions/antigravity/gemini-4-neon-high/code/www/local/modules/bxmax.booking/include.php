<?php

declare(strict_types=1);

use Bitrix\Main\Loader;

if (!Loader::includeModule('iblock'))
{
    return false;
}
