@extends('Admin.template')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4>Selamat Datang di Dashboard</h4>
    <p class="text-muted">
        Sistem Informasi Admin Sambal Bakar Indonesia
    </p>
</div>

<div class="d-flex gap-2 mb-4">

    <div class="card" style="flex: 1;">
        <div class="card-body">
            <h4>Total Artikel</h4>
            <h2>{{ $totalArtikel }}</h2>
            <p class="text-muted">Artikel website</p>
        </div>
    </div>

    <div class="card" style="flex: 1;">
        <div class="card-body">
            <h4>Total Menu</h4>
            <h2>{{ $totalMenu }}</h2>
            <p class="text-muted">Menu tersedia</p>
        </div>
    </div>

</div>


</div>

@endsection