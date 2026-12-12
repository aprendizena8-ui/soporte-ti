<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Repositories\TicketRepository;

final class TicketQueryService
{
    private const ESTADOS     = ['ABIERTO', 'EN CURSO', 'CERRADO'];
    private const PRIORIDADES = ['Alta', 'Media', 'Baja'];
    private const MAX_PER_PAGE = 100;

    public function __construct(private TicketRepository $tickets, private TicketMapper $mapper) {}

    public function listar(array $query): array
    {
        $errores = [];

        $estado = $this->texto($query, 'estado');
        if ($estado !== null && !in_array($estado, self::ESTADOS, true)) {
            $errores['estado'] = 'Valores permitidos: ABIERTO, EN CURSO, CERRADO';
        }

        $prioridad = $this->texto($query, 'prioridad');
        if ($prioridad !== null && !in_array($prioridad, self::PRIORIDADES, true)) {
            $errores['prioridad'] = 'Valores permitidos: Alta, Media, Baja';
        }

        $tecnico = $this->texto($query, 'tecnico');
        if ($tecnico !== null && !ctype_digit($tecnico)) {
            $errores['tecnico'] = 'Debe ser el id numérico del técnico';
        }

        $q = $this->texto($query, 'q');
        if ($q !== null) {
            $q = mb_substr($q, 0, 100);
        }

        $page = $this->texto($query, 'page') ?? '1';
        if (!ctype_digit($page) || (int) $page < 1) {
            $errores['page'] = 'Debe ser un entero mayor o igual a 1';
        }

        $perPage = $this->texto($query, 'per_page') ?? '10';
        if (!ctype_digit($perPage) || (int) $perPage < 1 || (int) $perPage > self::MAX_PER_PAGE) {
            $errores['per_page'] = 'Debe ser un entero entre 1 y ' . self::MAX_PER_PAGE;
        }

        if ($errores !== []) {
            throw new ValidationException('Los parámetros de consulta no son válidos', $errores);
        }

        $res = $this->tickets->listar(
            ['estado' => $estado, 'prioridad' => $prioridad, 'tecnico' => $tecnico === null ? null : (int) $tecnico, 'q' => $q],
            (int) $page,
            (int) $perPage
        );

        return [
            'data' => array_map([$this->mapper, 'resumen'], $res['rows']),
            'meta' => ['page' => (int) $page, 'per_page' => (int) $perPage, 'total' => $res['total']],
        ];
    }

    /** Devuelve el valor como texto, o null si no viene, está vacío o no es un string. */
    private function texto(array $query, string $key): ?string
    {
        $v = $query[$key] ?? null;
        if (!is_string($v)) {
            return null;
        }
        $v = trim($v);
        return $v === '' ? null : $v;
    }

     public function detalle(string $numero): array
    {
        if (!preg_match('/^TK-\d{4}-\d{6}$/', $numero)) {
            throw new NotFoundException('El ticket no existe');
        }
        $ticket = $this->tickets->findByNumero($numero);
        if ($ticket === null) {
            throw new NotFoundException('El ticket no existe');
        }
        return $this->mapper->detalle($ticket, $this->tickets->historialDe((int) $ticket['id']));
    }
}