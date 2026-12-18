<?php

namespace GordeevPro\FilamentRedirects\Http\Middleware;

use Closure;
use GordeevPro\FilamentRedirects\Models\Redirect;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $path = Redirect::normalize($request->getPathInfo());

        if ($path === '/' || Redirect::isReserved($path)) {
            return $next($request);
        }

        $modelClass = (string) config('filament-redirects.model', Redirect::class);
        $redirect = $modelClass::findFor($path);

        if ($redirect === null) {
            return $next($request);
        }

        $redirect->registerHit();

        if ($redirect->status_code === 410) {
            abort(410);
        }

        $target = (string) $redirect->to_path;

        if ($target === '') {
            return $next($request);
        }

        if ((bool) config('filament-redirects.preserve_query_string', true)) {
            $query = $request->getQueryString();

            if (filled($query) && ! str_contains($target, '?')) {
                $target .= '?' . $query;
            }
        }

        return redirect()->to($target, in_array($redirect->status_code, [301, 302], true) ? $redirect->status_code : 301);
    }
}
