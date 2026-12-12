<?php
declare(strict_types=1);

namespace App\Services;

final class SlaService
{
    public const HORAS = ['Alta' => 4, 'Media' => 24, 'Baja' => 72];
    public const UMBRAL_POR_VENCER = 0.25;

    public function fechaLimite(string $prioridad, \DateTimeImmutable $creado): \DateTimeImmutable
    {
        if (!isset(self::HORAS[$prioridad])) {
            throw new \InvalidArgumentException('Prioridad desconocida');
        }
        return $creado->modify('+' . self::HORAS[$prioridad] . ' hours');
    }

    /** @return 'VENCIDO'|'POR_VENCER'|'EN_TIEMPO'|'N/A' */
    public function indicador(
        string $estado,
        \DateTimeImmutable $creado,
        \DateTimeImmutable $vence,
        \DateTimeImmutable $ahora
    ): string {
        if ($estado === 'CERRADO') {
            return 'N/A';
        }
        if ($ahora >= $vence) {
            return 'VENCIDO';
        }
        $total     = $vence->getTimestamp() - $creado->getTimestamp();
        $restante  = $vence->getTimestamp() - $ahora->getTimestamp();
        return ($restante < $total * self::UMBRAL_POR_VENCER) ? 'POR_VENCER' : 'EN_TIEMPO';
    }
}