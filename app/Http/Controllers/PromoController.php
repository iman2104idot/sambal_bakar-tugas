<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    // Menampilkan daftar promo
    public function index()
    {
        $promos = Promo::latest()->paginate(10);

        return view('Admin.Promo.index', compact('promos'));
    }

    // Menampilkan form tambah promo
    public function create()
    {
        return view('Admin.Promo.create');
    }

    // Menyimpan promo baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_promo' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'jenis_diskon' => 'required|in:persentase,nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('promo', 'public');
        }

        Promo::create($validated);

        return redirect()
            ->route('admin.promo.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }

    // Menampilkan form edit promo
    public function edit(Promo $promo)
    {
        return view('Admin.Promo.edit', compact('promo'));
    }

    // Memperbarui data promo
    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'nama_promo' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'jenis_diskon' => 'required|in:persentase,nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->hasFile('gambar')) {
            if ($promo->gambar) {
                Storage::disk('public')->delete($promo->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('promo', 'public');
        } else {
            unset($validated['gambar']);
        }

        $promo->update($validated);

        return redirect()
            ->route('admin.promo.index')
            ->with('success', 'Promo berhasil diperbarui.');
    }

    // Menghapus promo
    public function destroy(Promo $promo)
    {
        if ($promo->gambar) {
            Storage::disk('public')->delete($promo->gambar);
        }

        $promo->delete();

        return redirect()
            ->route('admin.promo.index')
            ->with('success', 'Promo berhasil dihapus.');
    }
}