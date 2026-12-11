@extends('Admin.template')

@section('title', 'Kelola Menu')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Kelola Menu</h4>

            <a href="{{ route('admin.menu.create') }}" class="btn btn-primary">
                + Tambah Menu
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td>{{ $menus->firstItem() + $loop->index }}</td>

                            <td>
                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                     width="65" height="55"
                                     style="object-fit: cover;">
                            </td>

                            <td>{{ $menu->nama_menu }}</td>
                            <td>{{ $menu->kategori }}</td>
                            <td>Rp{{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td>{{ $menu->stok }}</td>
                            <td>{{ $menu->status }}</td>

                            <td>
                                <a href="{{ route('admin.menu.edit', $menu->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.menu.destroy', $menu->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="menu-pagination">

    <div class="pagination-info">
        Menampilkan {{ $menus->firstItem() ?? 0 }}
        sampai {{ $menus->lastItem() ?? 0 }}
        dari {{ $menus->total() }} menu
    </div>

    <div class="pagination-buttons">

        @if ($menus->onFirstPage())
            <span class="page-btn disabled">« Previous</span>
        @else
            <a href="{{ $menus->previousPageUrl() }}" class="page-btn">
                « Previous
            </a>
        @endif

        @foreach ($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
            <a href="{{ $url }}"
               class="page-btn {{ $menus->currentPage() == $page ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endforeach

        @if ($menus->hasMorePages())
            <a href="{{ $menus->nextPageUrl() }}" class="page-btn">
                Next »
            </a>
        @else
            <span class="page-btn disabled">Next »</span>
        @endif

    </div>

</div>

    </div>
</div>
<style>
.menu-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 25px;
}

.pagination-info {
    color: #777;
    font-size: 14px;
}

.pagination-buttons {
    display: flex;
    align-items: center;
    gap: 5px;
}

.page-btn {
    display: inline-block;
    padding: 7px 13px;
    border: 1px solid #ddd;
    border-radius: 5px;
    color: #dc3545;
    text-decoration: none;
    font-size: 14px;
}

.page-btn:hover,
.page-btn.active {
    background: #dc3545;
    border-color: #dc3545;
    color: white;
}

.page-btn.disabled {
    color: #aaa;
    background: #f5f5f5;
    cursor: not-allowed;
}
</style>
@endsection