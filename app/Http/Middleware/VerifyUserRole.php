<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    // Creación de un middleware para verificar que el usuario tenga el rol respectivo
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->route('user');

        if (!$user->hasRole($role))
        {
            return abort(403, 'This action is unauthorized.');
        }
        return $next($request);
    }
}
