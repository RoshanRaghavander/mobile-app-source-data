<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle($request, Closure $next): mixed
    {
        if (Session::has('localeLanguage')) {
            App::setLocale(Session::get('localeLanguage'));
        }
        return $next($request);
    }
}
