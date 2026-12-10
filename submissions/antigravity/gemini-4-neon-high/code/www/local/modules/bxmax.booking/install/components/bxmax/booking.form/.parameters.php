<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

$arComponentParameters = [
    'PARAMETERS' => [
        'PREFILL_SERVICE_ID' => [
            'PARENT' => 'BASE',
            'NAME' => 'ID предвыбранной услуги',
            'TYPE' => 'STRING',
            'DEFAULT' => '0',
        ],
        'PREFILL_MASTER_ID' => [
            'PARENT' => 'BASE',
            'NAME' => 'ID предвыбранного мастера',
            'TYPE' => 'STRING',
            'DEFAULT' => '0',
        ],
    ],
];
