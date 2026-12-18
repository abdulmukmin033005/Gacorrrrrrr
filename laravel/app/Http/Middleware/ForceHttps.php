<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            ! config('seo.force_https', false) ||
            app()->environment('local') ||
            $request->secure()
        ) {
            return $next($request);
        }

        $target = 'https://'.$request->getHttpHost().$request->getRequestUri();

        return redirect()->away($target, 301);
    }
}
