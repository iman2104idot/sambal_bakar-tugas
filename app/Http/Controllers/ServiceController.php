<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    // Menampilkan daftar service
    public function index()
    {
        $services = Service::latest()->paginate(10);

        return view('Admin.Service.index', compact('services'));
    }

    // Menampilkan form tambah service
    public function create()
    {
        return view('Admin.Service.create');
    }

    // Menyimpan service baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_service' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('service', 'public');
        }

        Service::create($validated);

        return redirect()
            ->route('admin.service.index')
            ->with('success', 'Service berhasil ditambahkan.');
    }

    // Menampilkan form edit service
    public function edit(Service $service)
    {
        return view('Admin.Service.edit', compact('service'));
    }

    // Memperbarui service
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nama_service' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->hasFile('gambar')) {
            if ($service->gambar) {
                Storage::disk('public')->delete($service->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('service', 'public');
        } else {
            unset($validated['gambar']);
        }

        $service->update($validated);

        return redirect()
            ->route('admin.service.index')
            ->with('success', 'Service berhasil diperbarui.');
    }

    // Menghapus service
    public function destroy(Service $service)
    {
        if ($service->gambar) {
            Storage::disk('public')->delete($service->gambar);
        }

        $service->delete();

        return redirect()
            ->route('admin.service.index')
            ->with('success', 'Service berhasil dihapus.');
    }
}