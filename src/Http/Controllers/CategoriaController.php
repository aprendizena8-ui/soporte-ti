<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\CategoriaRepository;

final class CategoriaController
{
    public function __construct(private CategoriaRepository $categorias) {}

    public function index(Request $request, array $params): void
    {
        $data = array_map(static fn (array $c): array => [
            'id'     => (int) $c['id'],
            'nombre' => $c['nombre'],
        ], $this->categorias->todas());

        Response::json(['data' => $data]);
    }
}