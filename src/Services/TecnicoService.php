<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\TecnicoRepository;

final class TecnicoService
{
    public const MAX_CARGA = 5;

    public function __construct(private TecnicoRepository $tecnicos) {}

    public function listarConCarga(): array
    {
        return array_map(static fn (array $t): array => [
            'id'         => (int) $t['id'],
            'nombre'     => $t['nombre'],
            'carga'      => (int) $t['carga'],
            'max_carga'  => self::MAX_CARGA,
            'disponible' => (int) $t['carga'] < self::MAX_CARGA,
        ], $this->tecnicos->activosConCarga());
    }
    
    public function tieneCapacidad(int $cargaActual): bool
    {
         return $cargaActual < self::MAX_CARGA;
    }
}