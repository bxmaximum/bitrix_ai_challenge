<?php

declare(strict_types=1);

use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\EntryRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Repository\EntryRepository;
use Bxmax\Booking\Internals\Repository\IblockCatalogRepository;
use Bxmax\Booking\Internals\Repository\SlotRepository;
use Bxmax\Booking\Internals\Service\BookingService;
use Bxmax\Booking\Internals\Service\NotificationService;
use Bxmax\Booking\Internals\Service\ScheduleGeneratorService;
use Bxmax\Booking\Internals\Service\SlotService;

return [
    'controllers' => [
        'value' => [
            'defaultNamespace' => '\\Bxmax\\Booking\\Infrastructure\\Controller',
            'namespaces' => [
                '\\Bxmax\\Booking\\Infrastructure\\Controller\\Api' => 'api',
            ],
        ],
        'readonly' => true,
    ],
    'services' => [
        'value' => [
            CatalogRepositoryInterface::class => [
                'className' => IblockCatalogRepository::class,
            ],
            IblockCatalogRepository::class => [
                'className' => IblockCatalogRepository::class,
            ],
            SlotRepositoryInterface::class => [
                'className' => SlotRepository::class,
            ],
            SlotRepository::class => [
                'className' => SlotRepository::class,
            ],
            EntryRepositoryInterface::class => [
                'className' => EntryRepository::class,
            ],
            EntryRepository::class => [
                'className' => EntryRepository::class,
            ],
            NotificationService::class => [
                'className' => NotificationService::class,
            ],
            ScheduleGeneratorService::class => [
                'constructor' => static fn (): ScheduleGeneratorService => new ScheduleGeneratorService(
                    new IblockCatalogRepository(),
                    new SlotRepository(),
                ),
            ],
            SlotService::class => [
                'constructor' => static fn (): SlotService => new SlotService(
                    new IblockCatalogRepository(),
                    new SlotRepository(),
                ),
            ],
            BookingService::class => [
                'constructor' => static fn (): BookingService => new BookingService(
                    new IblockCatalogRepository(),
                    new SlotRepository(),
                    new EntryRepository(),
                    new NotificationService(),
                ),
            ],
        ],
        'readonly' => true,
    ],
];
