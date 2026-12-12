<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\ConflictException;

final class EstadoService
{
    private const SIGUIENTE = ['ABIERTO' => 'EN CURSO', 'EN CURSO' => 'CERRADO'];

    public function validarTransicion(string $actual, string $nuevo): void
    {
        if ($actual === 'CERRADO') {
            throw new ConflictException('TRANSICION_INVALIDA', 'Un ticket CERRADO no puede reabrirse');
        }
        if ((self::SIGUIENTE[$actual] ?? null) !== $nuevo) {
            throw new ConflictException('TRANSICION_INVALIDA', "Un ticket $actual no puede pasar a $nuevo");
        }
    }
}