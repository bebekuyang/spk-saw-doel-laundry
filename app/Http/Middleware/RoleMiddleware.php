<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request,
                            Closure $next,
                            ...$roles): Response
    {
        if (!auth()->check()) {

            return redirect('/login');
        }

        $role = auth()->user()->role;

        if (!in_array($role, $roles)) {

            // Salah masuk pintu dashboard: arahkan ke dashboard sesuai peran
            if ($request->is('dashboard', 'dashboard-karyawan')) {

                return redirect($role === 'admin' ? '/dashboard' : '/dashboard-karyawan');
            }

            abort(403);
        }

        return $next($request);
    }
}