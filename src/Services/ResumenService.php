<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\TecnicoRepository;
use App\Repositories\TicketRepository;

final class ResumenService
{
    public function __construct(
        private TicketRepository $tickets,
        private TecnicoRepository $tecnicos
    ) {}

    public function obtener(): array
    {
        $porEstado = $this->tickets->conteoPorEstado();

        return [
            'por_estado' => $porEstado,
            'total'      => array_sum($porEstado),
            'vencidos'   => $this->tickets->contarVencidos(date('Y-m-d H:i:s')),
            'carga_tecnicos' => array_map(static fn (array $t): array => [
                'id'     => (int) $t['id'],
                'nombre' => $t['nombre'],
                'carga'  => (int) $t['carga'],
            ], $this->tecnicos->activosConCarga()),
        ];
    }
}