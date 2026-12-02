<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class HomeController extends Controller
{
    // Halaman Beranda
    public function index()
    {
    return view('page.home');
    }

    // Halaman Detail Menu
    public function show($id)
    {
        $menu = Menu::findOrFail($id);

        return view('page.detail-menu', compact('menu'));
    }

    // Halaman Daftar Menu
    public function menu()
    {
        $menus = Menu::paginate(9);

        return view('page.menu', compact('menus'));
    }
}