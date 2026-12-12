<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\ResumenService;

final class ResumenController
{
    public function __construct(private ResumenService $service) {}

    public function index(Request $request, array $params): void
    {
        Response::json(['data' => $this->service->obtener()]);
    }
}