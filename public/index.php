<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Services\TicketQueryService;
use App\Services\TicketQueryService;
use App\Services\TicketMapper;
use App\Http\Controllers\TicketController;
use App\Repositories\CategoriaRepository;
use App\Repositories\TicketRepository;
use App\Services\NumeroTicketService;
use App\Services\SlaService;
use App\Services\TicketService;
use App\Validators\TicketValidator;
use App\Http\Controllers\TecnicoController;
use App\Repositories\TecnicoRepository;
use App\Services\TecnicoService;
use App\Http\Controllers\UsuarioController;
use App\Repositories\UsuarioRepository;
use App\Services\UsuarioService;
use App\Config\Config;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Exceptions\ApiException;
use App\Http\Middleware\ApiKeyMiddleware;

// Nunca mostrar errores PHP al cliente
ini_set('display_errors', '0');
error_reporting(E_ALL);

$rootDir = dirname(__DIR__);

try {
    Config::load($rootDir . '/.env');
    date_default_timezone_set(Config::get('APP_TIMEZONE', 'America/Bogota'));

    $request = Request::capture();
    $auth    = new ApiKeyMiddleware();
    $router  = new Router();

    $usuarioController = new UsuarioController(new UsuarioService(new UsuarioRepository()));
    $router->get('/api/usuarios/{codigo}', [$usuarioController, 'show'], [$auth]);
    $tecnicoController = new TecnicoController(new TecnicoService(new TecnicoRepository()));
    $router->get('/api/tecnicos', [$tecnicoController, 'index'], [$auth]);
    $ticketRepo = new TicketRepository();
    $ticketController = new TicketController(new TicketService(
        $ticketRepo,
        new UsuarioRepository(),
        new TecnicoRepository(),
        new CategoriaRepository(),
        new TicketValidator(),
        new NumeroTicketService($ticketRepo),
        new SlaService()
    ));
    $ticketRepo = new TicketRepository();
    $sla        = new SlaService();
    $mapper     = new TicketMapper($sla);
    $ticketController = new TicketController(new TicketService(
        $ticketRepo,
        new UsuarioRepository(),
        new TecnicoRepository(),
        new CategoriaRepository(),
        new TicketValidator(),
        new NumeroTicketService($ticketRepo),
        $sla,
        $mapper
    ));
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
        new TicketQueryService($ticketRepo, $mapper)
    );
    $router->get('/api/tickets', [$ticketController, 'index'], [$auth]);
    $router->post('/api/tickets', [$ticketController, 'store'], [$auth]);
    $router->post('/api/tickets', [$ticketController, 'store'], [$auth]);
    $router->get('/api/tickets/{numero}', [$ticketController, 'show'], [$auth]);
    // Las rutas reales se registran aquí en las próximas ramas

    $router->dispatch($request);
} catch (ApiException $e) {
    Response::error($e->errorCode(), $e->getMessage(), $e->status(), $e->fields());
} catch (Throwable $e) {
    // Detalle solo al log del servidor, nunca al cliente
    error_log(sprintf("[%s] %s in %s:%d\n", date('c'), $e->getMessage(), $e->getFile(), $e->getLine()), 3, $rootDir . '/logs/app.log');
    Response::error('ERROR_INTERNO', 'Ocurrió un error interno. Intente nuevamente.', 500);
}