<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Exceptions;

use Exception;

class ContactException extends Exception
{
    public static function notFound(string $identifier): self
    {
        return new self("Contact [{$identifier}] introuvable.");
    }
}