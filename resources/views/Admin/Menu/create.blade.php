@extends('Admin.template')

@section('title', 'Tambah Menu')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h4 class="mb-4">Tambah Menu</h4>

        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control"
                       value="{{ old('nama_menu') }}" required>
                @error('nama_menu')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control"
                       value="{{ old('kategori') }}" required>
                @error('kategori')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                       min="0" step="0.01" value="{{ old('harga') }}" required>
                @error('harga')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                       min="0" value="{{ old('stok', 0) }}" required>
                @error('stok')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Menu</label>
                <input type="file" name="gambar" class="form-control"
                       accept=".jpg,.jpeg,.png,.webp" required>
                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Habis">Habis</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Menu</button>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection