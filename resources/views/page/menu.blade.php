@extends('layouts.app')

@section('title', 'Daftar Menu - Sambal Bakar Indonesia')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Daftar Menu</h1>
            <p>Nikmati berbagai hidangan lezat dari Sambal Bakar Indonesia.</p>
        </div>

        <div class="row g-4">

            @forelse ($menus as $menu)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">

                        @if ($menu->gambar)
                            <img
                                src="{{ asset($menu->gambar) }}"
                                class="card-img-top"
                                alt="{{ $menu->nama_menu }}"
                                style="height: 230px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body">
                            <h5 class="card-title fw-bold">
                                {{ $menu->nama_menu }}
                            </h5>

                            <p class="text-muted">
                                {{ $menu->kategori }}
                            </p>
                            <a href="{{ route('menu.show', $menu->id) }}"
                                class="btn btn-danger">
                                Lihat Detail
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>Belum ada menu yang tersedia.</p>
                </div>
            @endforelse

        </div>

        <div class="mt-4">
            {{ $menus->links() }}
        </div>

    </div>
</section>

@endsection