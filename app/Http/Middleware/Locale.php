<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;

/**
 * Checks the session for a specific locale, and if matches a configured locale, set the apps locale to it.
 *
 * @package App\Http\Middleware
 */
class Locale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $rawLocale = $request->session()->get('locale');
        if (in_array($rawLocale, Config::get('app.locales'))) {
            $locale = $rawLocale;
        } else {
            $locale = Config::get('app.locale');
        }

        App::setLocale($locale);
        return $next($request);
    }
}
