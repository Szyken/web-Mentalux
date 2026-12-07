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
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akses dibatasi. Halaman ini tidak tersedia untuk role Anda.',
                ], 403);
            }

            $dashboardRoute = match ($userRole) {
                'admin' => 'dashboard.admin',
                'psychologist' => 'dashboard.psychologist',
                'customer' => 'dashboard.customer',
                default => 'home',
            };

            if ($allowed === ['admin']) {
                $message = 'Maaf, halaman ini khusus untuk Administrator. Anda telah dialihkan kembali ke Dashboard Anda.';
            } elseif (in_array('psychologist', $allowed, true) && $userRole === 'customer') {
                $message = 'Maaf, halaman ini hanya tersedia untuk Psikolog. Anda telah dialihkan kembali ke Dashboard Anda.';
            } else {
                $message = 'Maaf, halaman yang Anda tuju tidak tersedia untuk akun Anda. Anda telah dialihkan kembali ke Dashboard Anda.';
            }

            return redirect()->route($dashboardRoute)->with('access_restricted', $message);
        }

        return $next($request);
    }
}
