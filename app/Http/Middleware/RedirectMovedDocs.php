<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectMovedDocs
{
    public function handle(Request $request, Closure $next): Response
    {
        $target = config('doc_redirects.'.$request->route('section').'/'.$request->route('slug'));

        if (! is_string($target)) {
            return $next($request);
        }

        [$section, $slug] = explode('/', $target, 2);

        return redirect()->route('docs.show', ['section' => $section, 'slug' => $slug], 301);
    }
}
