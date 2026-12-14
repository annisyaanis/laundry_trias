<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = strtolower(trim((string) (Auth::user()->role ?? '')));
        $allowedRoles = array_map(fn ($r) => strtolower(trim($r)), $roles);

        if (!in_array($userRole, $allowedRoles, true)) {
            if ($userRole === 'admin') {
                return redirect()->route('dashboard.index');
            }

            if ($userRole === 'pelanggan') {
                return redirect()->route('portal.beranda');
            }

            return redirect()->route('landing');
        }

        return $next($request);
    }
}
