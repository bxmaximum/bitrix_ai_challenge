<?php

return [
    'cache' => [
        'value' => [
            'type' => 'redis',
            'redis' => [
                'host' => 'redis',
                'port' => 6379,
            ],
            'serializer' => \Redis::SERIALIZER_IGBINARY,
            'sid' => 'laktochka_docker',
        ],
        'readonly' => false,
    ],
];
