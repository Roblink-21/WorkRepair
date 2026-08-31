<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ActiveUser
{
    /**
     * Verifica que el usuario autenticado esté activo.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return abort(401, 'Unauthenticated.');
        }

        if (!isset($user->state) || !$user->state) {
            return abort(403, 'This action is unauthorized.');
        }

        return $next($request);
    }
}
