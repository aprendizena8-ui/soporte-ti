<?php
declare(strict_types=1);

namespace App\Exceptions;

final class MethodNotAllowedException extends ApiException
{
    public function __construct()
    {
        parent::__construct('Método HTTP no permitido para esta ruta', 405, 'METODO_NO_PERMITIDO');
    }
}