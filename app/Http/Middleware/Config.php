<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class Config
 *
 * Middleware that will check against specific config settings
 *
 * @package App\Http\Middleware
 * @author: jthijssen@noxlogic.nl
 */
class Config
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param string $config The config key to check
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $config)
    {
        if (config($config)) {
            return $next($request);
        }

        abort(Response::HTTP_FORBIDDEN, 'Access denied');
    }
}
