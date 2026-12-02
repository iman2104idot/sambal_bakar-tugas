<nav class="navbar navbar-expand-lg sticky-top navbar-sambal">
    <div class="container py-2">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            SAMBAL BAKAR INDONESIA
        </a>

        <ul class="navbar-nav ms-auto flex-row gap-4">

            {{-- Beranda --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}#home">
                    Beranda
                </a>
            </li>

            {{-- About --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}#about">
                    About
                </a>
            </li>

            {{-- Service --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}#services">
                    Service
                </a>
            </li>

            {{-- Menu terpisah --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('menu.index') }}">
                    Menu
                </a>
            </li>

            {{-- Berita --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('artikel.index') }}">
                    Promo & Informasi
                </a>
            </li>

        </ul>

    </div>
</nav>