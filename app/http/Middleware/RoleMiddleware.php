<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Debugging: Cek apakah user login dan apa role-nya
        if (!auth()->check()) {
            abort(403, 'Anda belum login.');
        }

        $userRole = auth()->user()->role;

        // Cek apakah role user ada di dalam daftar role yang diizinkan
        if (!in_array($userRole, $roles)) {
            abort(403, 'Akses ditolak. Role Anda: ' . $userRole . '. Dibutuhkan: ' . implode(', ', $roles));
        }

        return $next($request);
    }
}