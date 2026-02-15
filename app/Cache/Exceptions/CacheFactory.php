<?php

namespace App\Cache\Exceptions;

use Exception;

class UnknownCacheDriverException extends Exception
{
    public function __construct(string $message, int $code = 500)
    {
        parent::__construct($message, $code);
    }
}

