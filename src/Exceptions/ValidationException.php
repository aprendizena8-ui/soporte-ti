<?php
declare(strict_types=1);

namespace App\Exceptions;

final class ValidationException extends ApiException
{
    public function __construct(string $message = 'Los datos enviados no son válidos', array $fields = [])
    {
        parent::__construct($message, 422, 'VALIDACION_FALLIDA', $fields);
    }
}