<?php
declare(strict_types=1);

namespace App\Exceptions;

final class UnauthorizedException extends ApiException
{
    public function __construct()
    {
        parent::__construct('API key ausente o inválida', 401, 'NO_AUTORIZADO');
    }
}