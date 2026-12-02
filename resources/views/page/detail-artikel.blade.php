@extends('layouts.app')

@section('content')

<div class="container py-5">

    {{-- Tombol Kembali --}}
    <a href="{{ route('artikel.index') }}"
       class="btn btn-outline-danger mb-4">
        &larr; Kembali ke Berita
    </a>

    <div class="row justify-content-center">
        <div class="col-lg-9">

            <article class="card border-0 shadow-sm">

                {{-- Gambar Artikel --}}
                @if ($artikel->gambar && file_exists(public_path($artikel->gambar)))
                    <img
                        src="{{ asset($artikel->gambar) }}"
                        class="card-img-top"
                        alt="{{ $artikel->judul }}"
                        style="height: 400px; object-fit: cover;"
                    >
                @else
                    <div class="d-flex align-items-center justify-content-center text-white"
                         style="height: 300px; background-color: #8b2e1b;">
                        <h4 class="fw-bold">SAMBAL BAKAR INDONESIA</h4>
                    </div>
                @endif

                <div class="card-body p-4 p-md-5">

                    {{-- Informasi Artikel --}}
                    <div class="mb-3 text-muted small">
                        <span>
                            {{ $artikel->tanggal_publikasi
                                ? $artikel->tanggal_publikasi->format('d F Y')
                                : 'Tanggal tidak tersedia' }}
                        </span>

                        <span class="mx-2">|</span>

                        <span>{{ $artikel->penulis }}</span>
                    </div>

                    {{-- Judul Artikel --}}
                    <h1 class="fw-bold mb-4">
                        {{ $artikel->judul }}
                    </h1>

                    {{-- Ringkasan --}}
                    <p class="lead text-muted">
                        {{ $artikel->ringkasan }}
                    </p>

                    <hr class="my-4">

                    {{-- Isi Artikel --}}
                    <div style="line-height: 1.9; white-space: pre-line;">
                        {{ $artikel->isi }}
                    </div>

                    {{-- Tombol Kembali --}}
                    <div class="mt-5">
                        <a href="{{ route('artikel.index') }}"
                           class="btn btn-danger">
                            Kembali ke Berita & Informasi
                        </a>
                    </div>

                </div>
            </article>

        </div>
    </div>

</div>

@endsection