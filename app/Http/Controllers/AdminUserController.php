<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    // Menampilkan daftar pengguna
    public function index(): View
    {
        $users = User::latest()->paginate(10);

        return view('Admin.users.users', compact('users'));
    }

    // Memberikan akses Admin
    public function approve(User $user): RedirectResponse
    {
        if ($user->role === 'super_admin') {
            return back()->with('error', 'Akun Super Admin tidak dapat diubah.');
        }

        $user->role = 'admin';
        $user->save();

        return back()->with('success', 'Akses Admin berhasil diberikan.');
    }

    // Mencabut akses Admin
    public function revoke(User $user): RedirectResponse
    {
        if ($user->role === 'super_admin') {
            return back()->with('error', 'Akun Super Admin tidak dapat diubah.');
        }

        $user->role = 'user';
        $user->save();

        return back()->with('success', 'Akses Admin berhasil dicabut.');
    }
}