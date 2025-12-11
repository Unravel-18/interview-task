<?php

namespace App\Exceptions;

use Throwable;

class BaseException extends \Exception
{
    public string $alias;
    public function __construct(string $alias = "", string $message = "", int $code = 0, ?Throwable $previous = null)
    {
        $this->alias = $alias;
        parent::__construct($message, $code, $previous);
    }

}
