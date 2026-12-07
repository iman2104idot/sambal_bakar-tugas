<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        return view('page.home');
    }

    public function menu()
    {
        $menus = Menu::paginate(9);

        return view('page.menu', compact('menus'));
    }

    public function show($id)
    {
        $menu = Menu::findOrFail($id);

        return view('page.detail-menu', compact('menu'));
    }
}