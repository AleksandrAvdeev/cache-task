<?php

require 'vendor/autoload.php';

$config = require 'config/cache.php';

try {
    $cache = \App\Cache\Factories\CacheFactory::create($config['default']);
} catch (\App\Cache\Exceptions\UnknownCacheDriverException $e) {
    echo $e->getMessage() . "\n";
    exit;
}

$cacheEntity = new \App\Cache\Dto\CacheEntityDto(
    'user_name',
    'Авдеев Александр Эдуардович',
    60
);

// Установка значения в кеш
$cache->set($cacheEntity);

// Проверка наличия данных в кеше
if ($cache->has('user_name')) {
    // Получение данных из кеша
    $userName = $cache->get('user_name');

    echo $userName . "\n";
}

// Удаление данных из кеша
$cache->delete('user_1');
