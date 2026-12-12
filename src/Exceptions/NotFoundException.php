<?php
declare(strict_types=1);

namespace App\Exceptions;

final class NotFoundException extends ApiException
{
    public function __construct(string $message = 'Recurso no encontrado')
    {
        parent::__construct($message, 404, 'NO_ENCONTRADO');
    }
}