@extends('Admin.template')

@section('title', 'Edit Artikel')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h5 class="mb-4">Form Edit Artikel</h5>

        <form action="{{ route('admin.artikel.update', $artikel->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="{{ old('judul', $artikel->judul) }}">

                @error('judul')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Artikel</label>

                @if($artikel->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $artikel->gambar) }}"
                             width="120"
                             alt="Gambar artikel">
                    </div>
                @endif

                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/*">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>

                @error('gambar')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text"
                       name="penulis"
                       class="form-control"
                       value="{{ old('penulis', $artikel->penulis) }}">

                @error('penulis')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ringkasan Artikel</label>
                <textarea name="ringkasan"
                          class="form-control"
                          rows="3">{{ old('ringkasan', $artikel->ringkasan) }}</textarea>

                @error('ringkasan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea name="isi"
                          class="form-control"
                          rows="6">{{ old('isi', $artikel->isi) }}</textarea>

                @error('isi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Publikasi</label>
                <input type="date"
                       name="tanggal_publikasi"
                       class="form-control"
                       value="{{ old('tanggal_publikasi', $artikel->tanggal_publikasi?->format('Y-m-d')) }}">

                @error('tanggal_publikasi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Update Artikel
                </button>

                <a href="{{ route('admin.artikel.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection