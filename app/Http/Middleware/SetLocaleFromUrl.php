<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromUrl
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $segment = $request->segment(1);

        if ($segment === 'en') {
            App::setLocale('en');
        } else {
            App::setLocale('fr');
        }

        return $next($request);
    }
}
