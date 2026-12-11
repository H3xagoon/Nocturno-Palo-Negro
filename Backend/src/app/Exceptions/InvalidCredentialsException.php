<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class InvalidCredentialsException extends Exception
{
    public function __construct(string $message = "Credenciales Invalidas", int $code = 401, Throwable|null $previous = null)
    {
        return parent::__construct($message, $code, $previous);
    }
}
