<?php

namespace App\Exceptions;

use Exception;
use Throwable;
use Override;

class AccountLockedException extends Exception
{
    public function __construct(string $message = "Cuenta de Usuario Bloqueada. Comuniquese con el Administrador del Sistema.", int $code = 403, Throwable|null $previous = null)
    {
        return parent::__construct($message, $code, $previous);
    }
}
