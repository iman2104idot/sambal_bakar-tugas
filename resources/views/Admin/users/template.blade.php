<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #f8f9fa;
            margin: 0;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #343a40;
            color: white;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-title {
            padding: 22px;
            text-align: center;
            font-size: 23px;
            font-weight: bold;
            border-bottom: 1px solid #555;
        }

        .sidebar a {
            display: block;
            padding: 13px 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #dc3545;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid #555;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .content {
            padding: 30px;
            flex: 1;
        }

        .footer {
            padding: 16px;
            text-align: center;
            background: white;
            color: #6c757d;
            border-top: 1px solid #ddd;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 160px;
            }

            .content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    <aside class="sidebar">

        <div class="sidebar-title">
            Panel Admin
        </div>

        <nav>
            <a href="{{ url('/admin') }}">Beranda</a>
            <a href="#">Artikel</a>
            <a href="#">Profil Perusahaan</a>
            <a href="#">Produk / Menu</a>
            <a href="#">Galeri</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="#" class="btn btn-danger w-100">
                Keluar
            </a>
        </div>

    </aside>

    <div class="main-content">

        <main class="content">
            @yield('content')
        </main>

        <footer class="footer">
            © {{ date('Y') }} Panel Admin. Semua hak dilindungi undang-undang.
        </footer>

    </div>

</div>

</body>
</html>