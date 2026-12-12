<?php
declare(strict_types=1);

namespace App\Exceptions;

final class ConflictException extends ApiException
{
    public function __construct(string $errorCode, string $message)
    {
        parent::__construct($message, 409, $errorCode);
    }
}