<?php

return [
    // Используемый драйвер для кеша
    'default' => 'file',

    // Настройки для каждого драйвера
    'stores' => [
        'file' => [
            'path' => __DIR__ . '/../storage/cache',
        ],
        'memory' => [
            'path' => null,
        ],
    ],
];
