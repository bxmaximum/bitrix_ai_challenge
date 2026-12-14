<?php

use Bxmax\Booking\Internals\Contract\Repository\EntryRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Service\CatalogInterface;
use Bxmax\Booking\Internals\Repository\EntryRepository;
use Bxmax\Booking\Internals\Repository\SlotRepository;
use Bxmax\Booking\Internals\Service\IblockCatalog;

return [
    'services' => [
        'value' => [
            SlotRepositoryInterface::class => [
                'className' => SlotRepository::class,
            ],
            EntryRepositoryInterface::class => [
                'className' => EntryRepository::class,
            ],
            CatalogInterface::class => [
                'className' => IblockCatalog::class,
            ],
        ],
        'readonly' => true,
    ],
    'controllers' => [
        'value' => [
            'defaultNamespace' => '\\Bxmax\\Booking\\Infrastructure\\Controller',
            'namespaces' => [
                '\\Bxmax\\Booking\\Infrastructure\\Controller\\Api' => 'Api',
            ],
        ],
        'readonly' => true,
    ],
];
