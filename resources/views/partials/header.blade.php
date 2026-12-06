<nav class="navbar navbar-expand-lg sticky-top navbar-sambal">
    <div class="container py-2">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            SAMBAL BAKAR INDONESIA
        </a>

        <ul class="navbar-nav ms-auto flex-row gap-4 align-items-center">

            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}#home">
                    Beranda
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}#about">
                    About
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}#services">
                    Service
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('menu.index') }}">
                    Menu
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('artikel.index') }}">
                    Promo & Informasi
                </a>
            </li>

            {{-- Admin --}}
<li class="nav-item">
    <a href="{{ route('login') }}" class="btn-sambal">
        Admin
    </a>
</li>

        </ul>

    </div>
</nav>