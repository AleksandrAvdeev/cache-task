<?php

namespace App\Cache\Interfaces;

use App\Cache\Dto\CacheEntityDto;

interface CacheInterface
{
    public function get(string $key);
    public function set(CacheEntityDto $cacheEntityDto): bool;
    public function delete(string $key): bool;
    public function has(string $key): bool;
}
