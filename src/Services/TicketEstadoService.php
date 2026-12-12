<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Repositories\TicketRepository;

final class TicketEstadoService
{
    private const ESTADOS = ['ABIERTO', 'EN CURSO', 'CERRADO'];

    public function __construct(
        private TicketRepository $tickets,
        private EstadoService $estados
    ) {}

    public function cambiarEstado(string $numero, ?array $body): void
    {
        if (!preg_match('/^TK-\d{4}-\d{6}$/', $numero)) {
            throw new NotFoundException('El ticket no existe');
        }
        if ($body === null) {
            throw new ValidationException('El cuerpo de la petición debe ser un JSON válido');
        }

        $errores = [];
        $nuevo = $body['estado'] ?? null;
        if (!is_string($nuevo) || !in_array($nuevo, self::ESTADOS, true)) {
            $errores['estado'] = 'Valores permitidos: ABIERTO, EN CURSO, CERRADO';
        }
        $obs = $body['observacion'] ?? null;
        if ($obs !== null && (!is_string($obs) || mb_strlen(trim($obs)) > 500)) {
            $errores['observacion'] = 'La observación debe ser texto de máximo 500 caracteres';
        }
        if ($errores !== []) {
            throw new ValidationException('Los datos enviados no son válidos', $errores);
        }
        $obs = ($obs === null || trim($obs) === '') ? null : trim($obs);

        $pdo = $this->tickets->pdo();
        $pdo->beginTransaction();
        try {
            $t = $this->tickets->bloquearPorNumero($numero);
            if ($t === null) {
                throw new NotFoundException('El ticket no existe');
            }

            // 1) Primero la transición (409)
            $this->estados->validarTransicion($t['estado'], $nuevo);

            // 2) Luego la solución obligatoria al cerrar (422)
            $solucion = null;
            if ($nuevo === 'CERRADO') {
                $solucion = isset($body['solucion']) && is_string($body['solucion'])
                    ? trim($body['solucion']) : '';
                $len = mb_strlen($solucion);
                if ($len < 10 || $len > 1000) {
                    throw new ValidationException('Los datos enviados no son válidos', [
                        'solucion' => 'Para cerrar debe registrar la solución aplicada (10 a 1000 caracteres)',
                    ]);
                }
            }

            $ahora   = date('Y-m-d H:i:s');
            $cerrado = $nuevo === 'CERRADO' ? $ahora : null;

            $this->tickets->actualizarEstado((int) $t['id'], $nuevo, $solucion, $cerrado);
            $this->tickets->insertarHistorial(
                (int) $t['id'],
                $t['estado'],
                $nuevo,
                null,
                null,
                $obs ?? ($solucion !== null ? mb_substr($solucion, 0, 500) : null),
                $ahora
            );
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}