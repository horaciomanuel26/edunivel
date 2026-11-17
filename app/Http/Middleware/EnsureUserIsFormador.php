<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsFormador
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isFormador(), 403, 'Apenas formadores podem aceder a esta área.');

        return $next($request);
    }
}
