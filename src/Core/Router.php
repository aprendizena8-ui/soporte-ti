<?php
declare(strict_types=1);

namespace App\Core;

use App\Exceptions\NotFoundException;
use App\Exceptions\MethodNotAllowedException;

final class Router
{
    /** @var array<int, array{method:string, regex:string, handler:callable, middleware:array}> */
    private array $routes = [];

    public function add(string $method, string $pattern, callable $handler, array $middleware = []): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = [
            'method'     => strtoupper($method),
            'regex'      => $regex,
            'handler'    => $handler,
            'middleware' => $middleware,
        ];
    }

    public function get(string $pattern, callable $handler, array $mw = []): void   { $this->add('GET', $pattern, $handler, $mw); }
    public function post(string $pattern, callable $handler, array $mw = []): void  { $this->add('POST', $pattern, $handler, $mw); }
    public function patch(string $pattern, callable $handler, array $mw = []): void { $this->add('PATCH', $pattern, $handler, $mw); }

    public function dispatch(Request $request): void
    {
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $request->path, $matches)) {
                continue;
            }
            $pathMatched = true;
            if ($route['method'] !== $request->method) {
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

            foreach ($route['middleware'] as $middleware) {
                $middleware($request);
            }
            ($route['handler'])($request, $params);
            return;
        }

        if ($pathMatched) {
            throw new MethodNotAllowedException();
        }
        throw new NotFoundException('Ruta no encontrada');
    }
}