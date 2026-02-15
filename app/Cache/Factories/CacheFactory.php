<?php

namespace App\Cache\Factories;

use App\Cache\Drivers\FileCache;
use App\Cache\Drivers\MemoryCache;
use App\Cache\Exceptions\UnknownCacheDriverException;
use App\Cache\Interfaces\CacheInterface;

class CacheFactory
{
    /**
     * @throws UnknownCacheDriverException
     */
    public static function create(string $driver): CacheInterface
    {
        switch ($driver) {
            case 'file':
                return new FileCache();
            case 'memory':
                return new MemoryCache();
            default:
                throw new UnknownCacheDriverException("Драйвер \"$driver\" не поддерживается");
        }
    }
}
