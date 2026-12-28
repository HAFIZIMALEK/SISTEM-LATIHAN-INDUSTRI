<?php

namespace App\Http\Middleware;

use App\Models\CompanySupervisor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Portal SV: sesi mesti dibuka melalui pautan emel, dan akses masih aktif (disemak pada setiap permintaan). */
class EnsureSupervisor
{
    public const SESSION_KEY = 'sv_access';

    public function handle(Request $request, Closure $next): Response
    {
        [$id, $version] = $request->session()->get(self::SESSION_KEY, [0, 0]);
        $supervisor = CompanySupervisor::with('company')->find($id);

        if (! $supervisor || ! $supervisor->isActive() || $supervisor->link_version !== $version) {
            $request->session()->forget(self::SESSION_KEY);

            return response()->view('supervisor.denied', [], 403);
        }

        $request->attributes->set('supervisor', $supervisor);
        view()->share('supervisor', $supervisor);

        return $next($request);
    }
}
