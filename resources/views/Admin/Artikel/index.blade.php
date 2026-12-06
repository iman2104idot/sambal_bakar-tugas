@extends('Admin.template')

@section('title', 'Kelola Artikel')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Artikel</h5>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.artikel.laporan') }}"
                   class="btn btn-danger">
                    Download PDF
                </a>

                <a href="{{ route('admin.artikel.create') }}"
                   class="btn btn-primary">
                    + Tambah Artikel
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tanggal Publikasi</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($artikels as $artikel)
                        <tr>
                            <td>{{ $loop->iteration + $artikels->firstItem() - 1 }}</td>

                            <td>
                                @if($artikel->gambar)
                                    <img src="{{ asset('storage/' . $artikel->gambar) }}"
                                         width="70"
                                         alt="Gambar artikel">
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $artikel->judul }}</td>
                            <td>{{ $artikel->penulis }}</td>

                            <td>
                                {{ $artikel->tanggal_publikasi
                                    ? $artikel->tanggal_publikasi->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.artikel.edit', $artikel->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.artikel.destroy', $artikel->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">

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
                            <td colspan="6" class="text-center">
                                Belum ada artikel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="artikel-pagination-wrapper">

    <div class="artikel-pagination-info">
        Menampilkan {{ $artikels->firstItem() ?? 0 }}–{{ $artikels->lastItem() ?? 0 }}
        dari {{ $artikels->total() }} artikel
    </div>

    @if ($artikels->hasPages())
        <div class="artikel-pagination">

            @if ($artikels->onFirstPage())
                <span class="page-disabled">‹</span>
            @else
                <a href="{{ $artikels->previousPageUrl() }}">‹</a>
            @endif

            @for ($page = 1; $page <= $artikels->lastPage(); $page++)
                <a href="{{ $artikels->url($page) }}"
                   class="{{ $artikels->currentPage() == $page ? 'page-active' : '' }}">
                    {{ $page }}
                </a>
            @endfor

            @if ($artikels->hasMorePages())
                <a href="{{ $artikels->nextPageUrl() }}">›</a>
            @else
                <span class="page-disabled">›</span>
            @endif

        </div>
    @endif

</div>
    </div>
</div>

@endsection