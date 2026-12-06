<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah pengguna sudah login
        if (!session()->has('admin_id')) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Silakan login terlebih dahulu.']);
        }

        // Ambil data pengguna dari database
        $user = User::find(session('admin_id'));

        // Periksa role pengguna
        if (!$user || !in_array($user->role, ['super_admin', 'admin'])) {

            session()->forget([
                'admin_id',
                'admin_name',
                'admin_role'
            ]);

            return redirect()->route('login')
                ->withErrors(['email' => 'Kamu tidak memiliki hak akses Admin.']);
        }

        return $next($request);
    }
}