<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hadkan route kepada koordinator LI (role = admin) sahaja.
 */
class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() && $request->user()->isAdmin(), 403, 'Akses untuk koordinator LI sahaja.');

        return $next($request);
    }
}
