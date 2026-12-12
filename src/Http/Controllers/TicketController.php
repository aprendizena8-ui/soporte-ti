<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\TicketEstadoService;
use App\Services\TicketQueryService;
use App\Services\TicketReasignacionService;
use App\Services\TicketService;

final class TicketController
{
    public function __construct(
        private TicketService $service,
        private TicketQueryService $queries,
        private TicketEstadoService $estados,
        private TicketReasignacionService $reasignaciones
    ) {}

    public function index(Request $request, array $params): void
    {
        Response::json($this->queries->listar($request->query));
    }

    public function store(Request $request, array $params): void
    {
        Response::json(['data' => $this->service->crear($request->json())], 201);
    }

    public function show(Request $request, array $params): void
    {
        Response::json(['data' => $this->queries->detalle($params['numero'])]);
    }

    public function cambiarEstado(Request $request, array $params): void
    {
        $this->estados->cambiarEstado($params['numero'], $request->json());
        Response::json(['data' => $this->queries->detalle($params['numero'])]);
    }

    public function reasignar(Request $request, array $params): void
    {
        $this->reasignaciones->reasignar($params['numero'], $request->json());
        Response::json(['data' => $this->queries->detalle($params['numero'])]);
    }
}