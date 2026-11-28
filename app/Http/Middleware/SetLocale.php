<?php

namespace App\Http\Middleware;

use App\models\language\Language;
use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle($request, Closure $next)
    {
        $active = Language::where('status', 1)->orderBy('priority')->pluck('code');
        $code = Session::get('locale');
        if (!$code || !$active->contains($code)) {
            $code = $active->first() ?: config('app.locale');
            Session::put('locale', $code);
        }

        App::setLocale(strncmp($code, 'en', 2) === 0 ? 'en' : $code);

        return $next($request);
    }
}
