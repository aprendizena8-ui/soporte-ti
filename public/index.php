<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Config\Config;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Exceptions\ApiException;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Repositories\CategoriaRepository;
use App\Repositories\TecnicoRepository;
use App\Repositories\TicketRepository;
use App\Repositories\UsuarioRepository;
use App\Services\EstadoService;
use App\Services\NumeroTicketService;
use App\Services\SlaService;
use App\Services\TecnicoService;
use App\Services\TicketEstadoService;
use App\Services\TicketMapper;
use App\Services\TicketQueryService;
use App\Services\TicketReasignacionService;
use App\Services\TicketService;
use App\Services\UsuarioService;
use App\Validators\TicketValidator;
use App\Http\Controllers\ResumenController;
use App\Services\ResumenService;

// Nunca mostrar errores PHP al cliente
ini_set('display_errors', '0');
error_reporting(E_ALL);

$rootDir = dirname(__DIR__);
// Todo lo que no sea /api: archivos estáticos o la página de la SPA
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (!str_starts_with($uriPath, '/api')) {
    if (PHP_SAPI === 'cli-server' && $uriPath !== '/' && is_file(__DIR__ . $uriPath)) {
        return false; // el servidor embebido sirve el archivo tal cual
    }
    if ($uriPath === '/') {
        require __DIR__ . '/app.php';
        exit;
    }
}

try {
    Config::load($rootDir . '/.env');
    date_default_timezone_set(Config::get('APP_TIMEZONE', 'America/Bogota'));

    $request = Request::capture();
    $auth    = new ApiKeyMiddleware();
    $router  = new Router();

    // Usuarios
    $usuarioController = new UsuarioController(new UsuarioService(new UsuarioRepository()));
    $router->get('/api/usuarios/{codigo}', [$usuarioController, 'show'], [$auth]);

    // Técnicos
    $tecnicoController = new TecnicoController(new TecnicoService(new TecnicoRepository()));
    $router->get('/api/tecnicos', [$tecnicoController, 'index'], [$auth]);

    // Categorías
    $categoriaController = new CategoriaController(new CategoriaRepository());
    $router->get('/api/categorias', [$categoriaController, 'index'], [$auth]);

    // Tickets
    $ticketRepo = new TicketRepository();
    $sla        = new SlaService();
    $mapper     = new TicketMapper($sla);

    $ticketController = new TicketController(
        new TicketService(
            $ticketRepo,
            new UsuarioRepository(),
            new TecnicoRepository(),
            new CategoriaRepository(),
            new TicketValidator(),
            new NumeroTicketService($ticketRepo),
            $sla,
            $mapper
        ),
        new TicketQueryService($ticketRepo, $mapper),
        new TicketEstadoService($ticketRepo, new EstadoService()),
        new TicketReasignacionService($ticketRepo, new TecnicoRepository())
    );
    $router->get('/api/tickets', [$ticketController, 'index'], [$auth]);
    $router->post('/api/tickets', [$ticketController, 'store'], [$auth]);
    $router->get('/api/tickets/{numero}', [$ticketController, 'show'], [$auth]);
    $router->patch('/api/tickets/{numero}/estado', [$ticketController, 'cambiarEstado'], [$auth]);
    $router->patch('/api/tickets/{numero}/tecnico', [$ticketController, 'reasignar'], [$auth]);
        // Resumen
    $resumenController = new ResumenController(new ResumenService($ticketRepo, new TecnicoRepository()));
    $router->get('/api/resumen', [$resumenController, 'index'], [$auth]);
    $router->dispatch($request);
} catch (ApiException $e) {
    Response::error($e->errorCode(), $e->getMessage(), $e->status(), $e->fields());
} catch (Throwable $e) {
    // Detalle solo al log del servidor, nunca al cliente
    error_log(sprintf("[%s] %s in %s:%d\n", date('c'), $e->getMessage(), $e->getFile(), $e->getLine()), 3, $rootDir . '/logs/app.log');
    Response::error('ERROR_INTERNO', 'Ocurrió un error interno. Intente nuevamente.', 500);
}