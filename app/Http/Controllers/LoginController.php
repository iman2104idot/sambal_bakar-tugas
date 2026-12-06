<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Memeriksa email dan password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->withInput();
        }

        // Hanya Super Admin dan Admin yang boleh login
        if (!in_array($user->role, ['super_admin', 'admin'])) {
            return back()->withErrors([
                'email' => 'Akun kamu belum memiliki izin akses Admin.',
            ])->withInput();
        }

        // Regenerasi session setelah login
        $request->session()->regenerate();

        // Menyimpan identitas pengguna
        Session::put('admin_id', $user->id);
        Session::put('admin_name', $user->name);
        Session::put('admin_role', $user->role);

        return redirect()->route('admin.home');
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}