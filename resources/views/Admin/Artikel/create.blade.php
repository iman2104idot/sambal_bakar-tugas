@extends('Admin.template')

@section('title', 'Tambah Artikel')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h5 class="mb-4">Form Tambah Artikel</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.artikel.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input type="text" name="judul" class="form-control"
                       value="{{ old('judul') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Artikel</label>
                <input type="file" name="gambar" class="form-control"
                       accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text" name="penulis" class="form-control"
                       value="{{ old('penulis') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ringkasan</label>
                <textarea name="ringkasan" class="form-control"
                          rows="3" required>{{ old('ringkasan') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea name="isi" class="form-control"
                          rows="6" required>{{ old('isi') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Publikasi</label>
                <input type="date" name="tanggal_publikasi"
                       class="form-control"
                       value="{{ old('tanggal_publikasi') }}">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Artikel
            </button>

            <a href="{{ route('admin.artikel.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection