<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArtikelController extends Controller
{
    public function index()
    {
    $artikels = Artikel::whereNotNull('tanggal_publikasi')
        ->whereDate('tanggal_publikasi', '<=', now()->toDateString())
        ->orderBy('tanggal_publikasi', 'desc')
        ->paginate(6);

        return view('page.artikel', compact('artikels'));
    }

    public function show($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('page.detail-artikel', compact('artikel'));
    }
}
