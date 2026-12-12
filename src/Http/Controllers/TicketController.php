<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\TicketService;

final class TicketController
{
    public function __construct(private TicketService $service) {}

    public function store(Request $request, array $params): void
    {
        Response::json(['data' => $this->service->crear($request->json())], 201);
    }
}