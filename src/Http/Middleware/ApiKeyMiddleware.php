<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use App\Config\Config;
use App\Core\Request;
use App\Exceptions\UnauthorizedException;

final class ApiKeyMiddleware
{
    public function __invoke(Request $request): void
    {
        $expected = (string) Config::get('API_KEY', '');
        $provided = $request->header('X-API-Key');

        if ($expected === '' || $provided === null || !hash_equals($expected, $provided)) {
            throw new UnauthorizedException();
        }
    }
}