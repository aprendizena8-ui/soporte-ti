<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\TecnicoService;

final class TecnicoController
{
    public function __construct(private TecnicoService $service) {}

    public function index(Request $request, array $params): void
    {
        Response::json(['data' => $this->service->listarConCarga()]);
    }
}