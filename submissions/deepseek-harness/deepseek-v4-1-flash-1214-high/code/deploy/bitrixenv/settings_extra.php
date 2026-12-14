<?php

return [
    'cache' => [
        'value' => [
            'type' => 'redis',
            'redis' => [
                'host' => '127.0.0.1',
                'port' => 6379,
            ],
            'serializer' => \Redis::SERIALIZER_IGBINARY,
            'sid' => 'laktochka_bxenv',
        ],
        'readonly' => false,
    ],
];
