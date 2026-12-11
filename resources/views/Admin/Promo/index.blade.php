@extends('Admin.template')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Kelola Promo & Diskon</h3>

        <a href="{{ route('admin.promo.create') }}" class="btn btn-primary">
            + Tambah Promo
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Promo</th>
                            <th>Diskon</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($promos as $promo)
                            <tr>
                                <td>{{ $promos->firstItem() + $loop->index }}</td>

                                <td>{{ $promo->nama_promo }}</td>

                                <td>
                                    @if($promo->jenis_diskon == 'persentase')
                                        {{ $promo->nilai_diskon }}%
                                    @else
                                        Rp{{ number_format($promo->nilai_diskon, 0, ',', '.') }}
                                    @endif
                                </td>

                                <td>
                                    {{ $promo->tanggal_mulai->format('d/m/Y') }}
                                    -
                                    {{ $promo->tanggal_berakhir->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if($promo->status == 'Aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>

                                <td>
                                    @if($promo->gambar)
                                        <img src="{{ asset('storage/' . $promo->gambar) }}"
                                             width="70" height="50"
                                             style="object-fit: cover;">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.promo.edit', $promo->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.promo.destroy', $promo->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus promo ini?')">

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
                                <td colspan="7" class="text-center">
                                    Belum ada data promo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small>
                    Menampilkan {{ $promos->firstItem() ?? 0 }}
                    sampai {{ $promos->lastItem() ?? 0 }}
                    dari {{ $promos->total() }} promo
                </small>

                <div>
                    @if($promos->onFirstPage())
                        <span class="btn btn-sm btn-secondary disabled">Previous</span>
                    @else
                        <a href="{{ $promos->previousPageUrl() }}"
                           class="btn btn-sm btn-secondary">Previous</a>
                    @endif

                    @foreach($promos->getUrlRange(1, $promos->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                           class="btn btn-sm {{ $promos->currentPage() == $page ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    @if($promos->hasMorePages())
                        <a href="{{ $promos->nextPageUrl() }}"
                           class="btn btn-sm btn-secondary">Next</a>
                    @else
                        <span class="btn btn-sm btn-secondary disabled">Next</span>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>

@endsection