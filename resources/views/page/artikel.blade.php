@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5">
        <span class="badge rounded-pill px-3 py-2"
              style="background-color: #8b2e1b;">
            SAMBAL BAKAR INDONESIA
        </span>

        <h1 class="fw-bold mt-3">promo & Informasi</h1>

        <p class="text-muted">
            Informasi seputar promo, menu, kualitas makanan, dan pelayanan restoran kami.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($artikels as $artikel)
            <div class="col-md-6 col-lg-4">

                <div class="card h-100 border-0 shadow-sm">

                    @if ($artikel->gambar && file_exists(public_path($artikel->gambar)))
                        <img
                            src="{{ asset($artikel->gambar) }}"
                            class="card-img-top"
                            alt="{{ $artikel->judul }}"
                            style="height: 220px; object-fit: cover;"
                        >
                    @else
                        <div class="d-flex align-items-center justify-content-center text-white"
                             style="height: 220px; background-color: #8b2e1b;">
                            <span class="fw-bold">SAMBAL BAKAR INDONESIA</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">

                        <small class="text-muted mb-2">
                            {{ $artikel->tanggal_publikasi->format('d M Y') }}
                        </small>

                        <h5 class="card-title fw-bold">
                            {{ $artikel->judul }}
                        </h5>

                        <p class="card-text text-muted">
                            {{ $artikel->ringkasan }}
                        </p>

                        <a href="{{ route('artikel.show', $artikel->id) }}"
                           class="btn btn-outline-danger mt-auto">
                            Baca Selengkapnya
                        </a>

                    </div>
                </div>

            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p>Belum ada berita atau informasi yang tersedia.</p>
            </div>
        @endforelse

    </div>

    <div class="mt-4">
        {{ $artikels->links() }}
    </div>

</div>
@endsection