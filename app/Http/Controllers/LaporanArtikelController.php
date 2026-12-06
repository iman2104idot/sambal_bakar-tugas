<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanArtikelController extends Controller
{
    public function cetak()
    {
        $artikels = Artikel::latest()->get();

        $pdf = Pdf::loadView('Admin.Artikel.laporan', compact('artikels'));

        return $pdf->download('laporan-artikel.pdf');
    }
}