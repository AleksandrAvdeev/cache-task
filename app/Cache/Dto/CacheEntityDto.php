<?php

namespace App\Cache\Dto;

class CacheEntityDto
{
    protected $key;
    protected $value;
    protected $ttl;

    public function __construct(
        string $key,
        $value,
        int $ttl = 3600
    )
    {
        $this->key = $key;
        $this->value = $value;
        $this->ttl = $ttl;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    protected function getValue()
    {
        return $this->value;

    }

    protected function getTtl(): int
    {
        return $this->ttl;
    }

    public function toArray(): array
    {
        return [
            'expires_at' => time() + $this->getTtl(),
            'value' => $this->getValue(),
        ];
    }
}
