
@extends('layouts.app')

@section('title', 'Detail Menu - Sambal Bakar Indonesia')

@section('content')

<section class="py-5">
    <div class="container">

        <a href="{{ route('home') }}"
           class="btn btn-outline-danger mb-4">
            &larr; Kembali ke Menu
        </a>

        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="row g-0">

                <div class="col-md-5">
                    @if ($menu->gambar && file_exists(public_path($menu->gambar)))
                        <img
                            src="{{ asset($menu->gambar) }}"
                            alt="{{ $menu->nama_menu }}"
                            class="w-100 h-100"
                            style="min-height: 300px; object-fit: cover;"
                        >
                    @else
                        <div class="menu-placeholder h-100"
                             style="min-height: 300px;">
                            {{ $menu->kategori }}
                        </div>
                    @endif
                </div>

                <div class="col-md-7">
                    <div class="card-body p-4 p-md-5">

                        <span class="badge text-bg-danger mb-3">
                            {{ $menu->kategori }}
                        </span>

                        <h1 class="fw-bold mb-3">
                            {{ $menu->nama_menu }}
                        </h1>

                        <p class="text-secondary">
                            {{ $menu->deskripsi }}
                        </p>

                        <h3 class="text-danger fw-bold my-4">
                            Rp{{ number_format($menu->harga, 0, ',', '.') }}
                        </h3>

                        <p>
                            Status:
                            <span class="badge {{ $menu->status === 'Tersedia' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $menu->status }}
                            </span>
                        </p>

                        <a href="{{ route('home') }}#menu"
                           class="btn btn-danger mt-3">
                            Lihat Menu Lainnya
                        </a>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
