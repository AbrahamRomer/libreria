<?php

namespace App\Http\Middleware;

use Closure;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if ($request->session()->get('admin_logged', false)) {
            return $next($request);
        }

        return redirect('/login')->with('error', 'Debes iniciar sesión como administrador.');
    }
}
