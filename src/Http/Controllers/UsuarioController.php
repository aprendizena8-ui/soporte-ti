<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\UsuarioService;

final class UsuarioController
{
    public function __construct(private UsuarioService $service) {}

    public function show(Request $request, array $params): void
    {
        Response::json(['data' => $this->service->obtenerPorCodigo($params['codigo'])]);
    }
}