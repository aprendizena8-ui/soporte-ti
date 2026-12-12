<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\ConflictException;
use App\Exceptions\ValidationException;
use App\Repositories\CategoriaRepository;
use App\Repositories\TecnicoRepository;
use App\Repositories\TicketRepository;
use App\Repositories\UsuarioRepository;
use App\Validators\TicketValidator;

final class TicketService
{
    public function __construct(
        private TicketRepository $tickets,
        private UsuarioRepository $usuarios,
        private TecnicoRepository $tecnicos,
        private CategoriaRepository $categorias,
        private TicketValidator $validator,
        private NumeroTicketService $numeros,
        private SlaService $sla,
        private TicketMapper $mapper
    ) {}

    public function crear(?array $body): array
    {
        $d = $this->validator->validarCreacion($body);

        // Reglas que dependen de la BD (fuera de la transacción, solo lectura)
        $usuario = $this->usuarios->findByCodigo($d['usuario_codigo']);
        if ($usuario === null || (int) $usuario['activo'] !== 1) {
            throw new ValidationException('Los datos enviados no son válidos', [
                'usuario_codigo' => 'El usuario no existe o está inactivo',
            ]);
        }
        if (!$this->categorias->existe($d['categoria_id'])) {
            throw new ValidationException('Los datos enviados no son válidos', [
                'categoria_id' => 'La categoría no existe',
            ]);
        }

        $pdo   = $this->tickets->pdo();
        $ahora = new \DateTimeImmutable('now');
        $vence = $this->sla->fechaLimite($d['prioridad'], $ahora);

        $pdo->beginTransaction();
        try {
            // 1) Bloquea al técnico y valida tope de carga
            $tecnico = $this->tecnicos->findActivoParaActualizar($d['tecnico_id']);
            if ($tecnico === null) {
                throw new ValidationException('Los datos enviados no son válidos', [
                    'tecnico_id' => 'El técnico no existe o está inactivo',
                ]);
            }
            if (!(new TecnicoService($this->tecnicos))->tieneCapacidad($this->tecnicos->contarActivos($d['tecnico_id']))) {
                throw new ConflictException(
                    'TECNICO_SIN_CAPACIDAD',
                    'El técnico ya tiene ' . TecnicoService::MAX_CARGA . ' tickets activos'
                );
            }

            // 2) Consecutivo, 3) ticket, 4) historial
            $numero   = $this->numeros->generar($ahora);
            $fechaSql = $ahora->format('Y-m-d H:i:s');

            $ticketId = $this->tickets->insertar([
                'numero'       => $numero,
                'usuario_id'   => (int) $usuario['id'],
                'categoria_id' => $d['categoria_id'],
                'tecnico_id'   => $d['tecnico_id'],
                'descripcion'  => $d['descripcion'],
                'prioridad'    => $d['prioridad'],
                'creado_en'    => $fechaSql,
                'vence_en'     => $vence->format('Y-m-d H:i:s'),
            ]);
            $this->tickets->insertarHistorial($ticketId, null, 'ABIERTO', null, $d['tecnico_id'], 'Ticket creado', $fechaSql);

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return $this->mapper->resumen($this->tickets->findByNumero($numero));
    }
}