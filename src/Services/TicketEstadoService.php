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
            $this->estados->validarTransicion($t['estado'], $nuevo);

            $ahora = date('Y-m-d H:i:s');
            $this->tickets->actualizarEstado((int) $t['id'], $nuevo, null, null);
            $this->tickets->insertarHistorial((int) $t['id'], $t['estado'], $nuevo, null, null, $obs, $ahora);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}