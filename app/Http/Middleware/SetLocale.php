<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('basalt.locales'));
        $chosen = $request->cookie('locale');

        // An explicit choice beats the browser. With no match at all the first locale wins.
        app()->setLocale(is_string($chosen) && in_array($chosen, $supported, true)
            ? $chosen
            : $request->getPreferredLanguage($supported));

        return $next($request);
    }
}
