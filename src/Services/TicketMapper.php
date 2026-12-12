<?php
declare(strict_types=1);

namespace App\Services;

final class TicketMapper
{
    public function __construct(private SlaService $sla) {}

    public static function iso(?string $fecha): ?string
    {
        return $fecha === null ? null : (new \DateTimeImmutable($fecha))->format('c');
    }

    public function resumen(array $r): array
    {
        $creado = new \DateTimeImmutable($r['creado_en']);
        $vence  = new \DateTimeImmutable($r['vence_en']);

        return [
            'numero'    => $r['numero'],
            'usuario'   => $r['usuario'],
            'categoria' => $r['categoria'],
            'prioridad' => $r['prioridad'],
            'tecnico'   => $r['tecnico'],
            'estado'    => $r['estado'],
            'creado'    => $creado->format('c'),
            'vence'     => $vence->format('c'),
            'sla'       => $this->sla->indicador($r['estado'], $creado, $vence, new \DateTimeImmutable('now')),
        ];
    }
}