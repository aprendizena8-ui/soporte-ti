<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\TicketRepository;

final class NumeroTicketService
{
    public function __construct(private TicketRepository $tickets) {}

    /** Formato TK-AAAA-NNNNNN. Requiere transacción abierta. */
    public function generar(\DateTimeImmutable $ahora): string
    {
        $anio = (int) $ahora->format('Y');
        $consecutivo = $this->tickets->siguienteConsecutivo($anio);
        return sprintf('TK-%d-%06d', $anio, $consecutivo);
    }
}