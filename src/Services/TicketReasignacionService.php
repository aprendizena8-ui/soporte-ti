<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Repositories\TecnicoRepository;
use App\Repositories\TicketRepository;

final class TicketReasignacionService
{
    public function __construct(
        private TicketRepository $tickets,
        private TecnicoRepository $tecnicos
    ) {}

    public function reasignar(string $numero, ?array $body): void
    {
        if (!preg_match('/^TK-\d{4}-\d{6}$/', $numero)) {
            throw new NotFoundException('El ticket no existe');
        }
        if ($body === null) {
            throw new ValidationException('El cuerpo de la petición debe ser un JSON válido');
        }

        $tecnicoId = $body['tecnico_id'] ?? null;
        $obs = $body['observacion'] ?? null;
        $errores = [];
        if (!is_int($tecnicoId) || $tecnicoId <= 0) {
            $errores['tecnico_id'] = 'El técnico es obligatorio';
        }
        if ($obs !== null && (!is_string($obs) || mb_strlen(trim($obs)) > 500)) {
            $errores['observacion'] = 'La observación debe ser texto de máximo 500 caracteres';
        }
        if ($errores !== []) {
            throw new ValidationException('Los datos enviados no son válidos', $errores);
        }
        $obs = ($obs === null || trim($obs) === '') ? 'Reasignación de técnico' : trim($obs);

        $pdo = $this->tickets->pdo();
        $pdo->beginTransaction();
        try {
            $t = $this->tickets->bloquearPorNumero($numero);
            if ($t === null) {
                throw new NotFoundException('El ticket no existe');
            }
            if ($t['estado'] === 'CERRADO') {
                throw new ConflictException('TICKET_CERRADO', 'No se puede reasignar un ticket CERRADO');
            }
            if ((int) $t['tecnico_id'] === $tecnicoId) {
                throw new ValidationException('Los datos enviados no son válidos', [
                    'tecnico_id' => 'El ticket ya está asignado a ese técnico',
                ]);
            }
            if ($this->tecnicos->findActivoParaActualizar($tecnicoId) === null) {
                throw new ValidationException('Los datos enviados no son válidos', [
                    'tecnico_id' => 'El técnico no existe o está inactivo',
                ]);
            }
            if ($this->tecnicos->contarActivos($tecnicoId) >= TecnicoService::MAX_CARGA) {
                throw new ConflictException(
                    'TECNICO_SIN_CAPACIDAD',
                    'El técnico ya tiene ' . TecnicoService::MAX_CARGA . ' tickets activos'
                );
            }

            $this->tickets->actualizarTecnico((int) $t['id'], $tecnicoId);
            $this->tickets->insertarHistorial(
                (int) $t['id'], $t['estado'], $t['estado'], (int) $t['tecnico_id'], $tecnicoId, $obs, date('Y-m-d H:i:s')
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