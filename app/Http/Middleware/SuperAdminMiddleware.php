<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah pengguna sudah login
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        // Ambil data pengguna dari database
        $user = User::find(session('admin_id'));

        // Periksa apakah pengguna adalah Super Admin
        if (!$user || $user->role !== 'super_admin') {
            abort(403, 'Akses hanya diperbolehkan untuk Super Admin.');
        }

        // Izinkan akses jika pengguna adalah Super Admin
        return $next($request);
    }
}