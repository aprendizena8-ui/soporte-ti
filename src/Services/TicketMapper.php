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

    public function detalle(array $r, array $historial): array
    {
        return $this->resumen($r) + [
            'usuario_codigo' => $r['usuario_codigo'],
            'cargo'          => $r['cargo'],
            'area'           => $r['area'],
            'descripcion'    => $r['descripcion'],
            'solucion'       => $r['solucion'],
            'cerrado'        => self::iso($r['cerrado_en']),
            'historial'      => array_map(static fn (array $h): array => [
                'fecha'            => self::iso($h['creado_en']),
                'estado_anterior'  => $h['estado_anterior'],
                'estado_nuevo'     => $h['estado_nuevo'],
                'tecnico_anterior' => $h['tecnico_anterior'],
                'tecnico_nuevo'    => $h['tecnico_nuevo'],
                'observacion'      => $h['observacion'],
            ], $historial),
        ];
    }
}