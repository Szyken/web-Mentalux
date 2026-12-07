<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Cek role user yang login.
     * Pemakaian: ->middleware('role:admin') atau ->middleware('role:psychologist,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = strtolower(Auth::user()->role ?? '');
        $allowed = array_map('strtolower', $roles);

        if (!in_array($userRole, $allowed, true)) {
            abort(403, 'Akses ditolak. Halaman ini tidak tersedia untuk role Anda.');
        }

        return $next($request);
    }
}
