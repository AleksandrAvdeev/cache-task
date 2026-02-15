<?php

namespace App\Cache\Drivers;

use App\Cache\Dto\CacheEntityDto;
use App\Cache\Interfaces\CacheInterface;

class MemoryCache implements CacheInterface
{
    protected $storage = [];

    public function get(string $key)
    {
        if (!$this->has($key)) {
            return null;
        }

        return $this->storage[$key]['value'];
    }

    public function set(CacheEntityDto $cacheEntityDto): bool
    {
        $this->storage[$cacheEntityDto->getKey()] = $cacheEntityDto->toArray();

        return true;
    }

    public function delete(string $key): bool
    {
        unset($this->storage[$key]);

        return true;
    }

    public function has(string $key): bool
    {
        if (!isset($this->storage[$key])) {
            return false;
        }

        if (time() > $this->storage[$key]['expires_at']) {
            $this->delete($key);

            return false;
        }

        return true;
    }
}
