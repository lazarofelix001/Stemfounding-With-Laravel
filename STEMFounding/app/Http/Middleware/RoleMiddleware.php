<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
        public function handle(Request $request, Closure $next, ...$roles): Response
    {
                if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Por favor inicia sesión primero.');
        }

        $userRole = Auth::user()->role;

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        return redirect()->route('home')->with('error', 'No tienes permisos para acceder a esta página.');
    }
}
