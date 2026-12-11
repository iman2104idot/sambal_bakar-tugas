@extends('Admin.template')

@section('title', 'Edit Menu')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h4 class="mb-4">Edit Menu</h4>

        <form action="{{ route('admin.menu.update', $menu->id) }}"
              method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control"
                       value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                @error('nama_menu')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control"
                       value="{{ old('kategori', $menu->kategori) }}" required>
                @error('kategori')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                          rows="3" required>{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                       min="0" step="0.01"
                       value="{{ old('harga', $menu->harga) }}" required>
                @error('harga')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                       min="0" value="{{ old('stok', $menu->stok) }}" required>
                @error('stok')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label><br>

                @if($menu->gambar)
                    <img src="{{ asset('storage/' . $menu->gambar) }}"
                         width="120" class="mb-2 rounded">
                @endif

                <input type="file" name="gambar" class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Tersedia"
                        {{ old('status', $menu->status) == 'Tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="Habis"
                        {{ old('status', $menu->status) == 'Habis' ? 'selected' : '' }}>
                        Habis
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection