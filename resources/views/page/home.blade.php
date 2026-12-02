@extends('layouts.app')

@section('title', 'Beranda - Sambal Bakar Indonesia')

@section('content')

{{-- HERO --}}
<section id="home" class="hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            Sambal Bakar Indonesia
        </h1>

        <p class="lead mb-4">
            Nikmati cita rasa sambal bakar yang menggugah selera.
        </p>

        <a href="{{ route('menu.index') }}" class="btn-sambal">
            Lihat Menu Kami
        </a>
    </div>
</section>

{{-- TENTANG KAMI --}}
<section id="about" class="py-5">
    <div class="container">
        <div class="about-box p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <h2 class="section-title mb-3">
                        Tentang Kami
                    </h2>

                    <p>
                        Sambal Bakar Indonesia merupakan usaha kuliner
                        yang menyajikan berbagai pilihan makanan dengan
                        cita rasa sambal bakar khas Indonesia.
                    </p>

                    <p class="mb-0">
                        Kami berkomitmen menyajikan makanan yang lezat,
                        pelayanan yang baik, dan pengalaman makan yang
                        menyenangkan bagi pelanggan.
                    </p>
                </div>

                <div class="col-md-6 text-center">
                    <div class="menu-placeholder rounded-4"
                         style="height: 240px;">
                        Sambal Bakar Indonesia
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LAYANAN --}}
<section id="services" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Layanann kami</h2>
            <p class="text-secondary">
                Memberikan kemudahan dan kenyamanan bagi pelanggan.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card service-card shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-bold">Dine In</h5>
                        <p class="text-secondary mb-0">
                            Pelanggan dapat menikmati hidangan langsung
                            di tempat dengan nyaman.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-bold">Takeway</h5>
                        <p class="text-secondary mb-0">
                            Pelanggan dapat memesan makanan untuk
                            dinikmati di rumah atau tempat lain.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-bold">Online</h5>
                        <p class="text-secondary mb-0">
                            Pelanggan dapat menikmati kemudahan
                            pemesanan melalui layanan pesan via online.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

