<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActiveUser
{
    // Creación de un middleware para verificar que el usuario este activo
    public function handle(Request $request, Closure $next)
    {
        $user = $request->route('user');

        if (!$user->state)
        {
            return abort(403, 'This action is unauthorized.');
        }
        return $next($request);
    }
}
