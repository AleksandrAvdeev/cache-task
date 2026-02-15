<?php

namespace App\Cache\Drivers;

use App\Cache\Dto\CacheEntityDto;
use App\Cache\Interfaces\CacheInterface;

class FileCache implements CacheInterface
{
    protected $storagePath;

    public function __construct()
    {
        $config = require 'config/cache.php';
        $this->storagePath = $config['stores'][$config['default']]['path'];

        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0775, true);
        }
    }

    protected function getFilePath(string $key): string
    {
        return $this->storagePath . "/$key.cache";
    }

    public function get(string $key)
    {
        if (!$this->has($key)) {
            return null;
        }

        $content = file_get_contents($this->getFilePath($key));
        $data = unserialize($content);

        return $data['value'];
    }

    public function set(CacheEntityDto $cacheEntityDto): bool
    {
        return (bool) file_put_contents($this->getFilePath($cacheEntityDto->getKey()), serialize($cacheEntityDto->toArray()));
    }

    public function delete(string $key): bool
    {
        $file = $this->getFilePath($key);
        if (file_exists($file)) {
            return unlink($file);
        }

        return false;
    }

    public function has(string $key): bool
    {
        $file = $this->getFilePath($key);
        if (!file_exists($file)) {
            return false;
        }

        $content = file_get_contents($file);
        $data = unserialize($content);

        if (time() > $data['expires_at']) {
            $this->delete($key);

            return false;
        }

        return true;
    }
}
