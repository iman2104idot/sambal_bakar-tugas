<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f5f7;
            color: #333;
        }

        /* LAYOUT UTAMA */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* SIDEBAR */
        .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 250px;
    overflow-y: auto;
    z-index: 1000;
}
        .sidebar {
            width: 250px;
            min-width: 250px;
            background: #512b1b;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sidebar h4 {
            padding: 25px 15px;
            text-align: center;
            border-bottom: 1px solid #754b39;
            font-size: 18px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px 22px;
            font-size: 14px;
            transition: background 0.2s;
        }

        .sidebar a:hover {
            background: #75432e;
        }

        /* LOGOUT */
        .sidebar-logout {
            margin-top: auto;
            padding: 20px 15px;
        }

        .sidebar-logout button {
            width: 100%;
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .sidebar-logout button:hover {
            background: #bb2d3b;
        }

        /* KONTEN UTAMA */
        .main-content {
    margin-left: 250px;
    min-height: 100vh;
    width: calc(100% - 250px);
}
        .main-content {
            flex: 1;
            min-width: 0;
            min-height: 100vh;
            padding: 25px;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 18px 22px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .topbar h5 {
            font-size: 18px;
        }

        .topbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .admin-greeting {
            font-size: 14px;
            font-weight: 600;
        }

        /* AREA KONTEN */
        .page-content {
            width: 100%;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .card-body {
            padding: 25px;
        }

        /* TABEL */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }

        .table th,
        .table td {
            padding: 12px;
            border: 1px solid #dee2e6;
            text-align: left;
            font-size: 14px;
        }

        .table-dark th {
            background: #512b1b;
            color: white;
        }

        .table-striped tbody tr:nth-child(even) {
            background: #f8f8f8;
        }

        .table img {
            width: 70px;
            height: 55px;
            object-fit: cover;
            border-radius: 5px;
        }

        /* TOMBOL */
        .btn {
            display: inline-block;
            padding: 8px 13px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-primary {
            background: #512b1b;
            color: white;
        }

        .btn-warning {
            background: #ffc107;
            color: #222;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }

        /* FORM */
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        .mb-3 {
            margin-bottom: 18px;
        }

        .mb-4 {
            margin-bottom: 22px;
        }

        .mt-3 {
            margin-top: 18px;
        }

        /* UTILITAS */
        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .align-items-center {
            align-items: center;
        }

        .gap-2 {
            gap: 8px;
        }

        .text-center {
            text-align: center;
        }

        .text-danger {
            color: #dc3545;
        }

        .text-muted {
            color: #777;
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
        }

        /* PAGINATION ARTIKEL */
        .artikel-pagination-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 20px;
            gap: 10px;
        }

        .artikel-pagination-info {
            font-size: 12px;
            color: #777;
            text-align: center;
        }

        .artikel-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
        }

        .artikel-pagination a,
        .artikel-pagination span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            color: #512b1b;
        }

        .artikel-pagination a:hover,
        .artikel-pagination .page-active {
            background: #512b1b;
            color: white;
            border-color: #512b1b;
        }

        .artikel-pagination .page-disabled {
            color: #aaa;
            background: #f5f5f5;
        }

        /* FOOTER */
        .admin-footer {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #ddd;
            color: #777;
            font-size: 13px;
            width: 100%;
        }

        .admin-footer p {
            margin: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 180px;
                min-width: 180px;
            }

            .main-content {
                padding: 15px;
            }

            .card-body {
                padding: 15px;
            }

            .topbar-content {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: 140px;
                min-width: 140px;
            }

            .sidebar h4 {
                font-size: 14px;
            }

            .sidebar a {
                padding: 12px;
                font-size: 12px;
            }

            .main-content {
                padding: 10px;
            }

            .topbar {
                padding: 12px;
            }

            .admin-greeting {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

   <!-- SIDEBAR -->
<aside class="sidebar">

    <h4>Admin Sambal Bakar</h4>

    <a href="{{ url('/admin') }}">
        Dashboard
    </a>

    <a href="{{ route('admin.artikel.index') }}">
        Kelola Artikel
    </a>

    <a href="{{ route('admin.menu.index') }}">
        Kelola Menu
    </a>

    <a href="{{ route('admin.service.index') }}">
        Kelola Service
    </a>

    <a href="{{ route('admin.promo.index') }}">
        Kelola Promo & Diskon
    </a>

    {{-- Menu khusus Super Admin --}}
    @if(session('admin_role') === 'super_admin')
        <a href="{{ route('admin.users.index') }}">
            Kelola Pengguna
        </a>
    @endif

    <a href="{{ url('/') }}" target="_blank">
        Lihat Website
    </a>

    <!-- LOGOUT -->
    <div class="sidebar-logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit">
                Logout
            </button>
        </form>
    </div>

</aside>
    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div class="topbar-content">

                <h5>
                    @yield('title', 'Dashboard')
                </h5>

                <div class="admin-greeting">
                    Halo, {{ session('admin_name', 'Admin') }} 👋
                </div>

            </div>

        </div>

        <!-- ISI HALAMAN -->
        <div class="page-content">
            @yield('content')
        </div>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <p>
                &copy; {{ date('Y') }} Sambal Bakar Indonesia.
                All Rights Reserved.
            </p>
        </footer>

    </main>

</div>

</body>
</html>
