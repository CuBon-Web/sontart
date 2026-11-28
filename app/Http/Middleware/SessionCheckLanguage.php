<?php

namespace App\Http\Middleware;

use Closure;
use Session;

class SessionCheckLanguage
{
    public function handle($request, Closure $next)
    {
        if (!Session::has('locale')) {
            Session::put('locale', config('app.locale'));
        }

        return $next($request);
    }
}
