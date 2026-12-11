@extends('Admin.template')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Kelola Service</h3>

        <a href="{{ route('admin.service.create') }}" class="btn btn-primary">
            + Tambah Service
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
                            <th>Nama Service</th>
                            <th>Deskripsi</th>
                            <th>Gambar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($services as $service)
                            <tr>
                                <td>{{ $services->firstItem() + $loop->index }}</td>

                                <td>{{ $service->nama_service }}</td>

                                <td>{{ Str::limit($service->deskripsi, 70) }}</td>

                                <td>
                                    @if($service->gambar)
                                        <img src="{{ asset('storage/' . $service->gambar) }}"
                                             width="70" height="50"
                                             style="object-fit: cover;">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if($service->status == 'Aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.service.edit', $service->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.service.destroy', $service->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus service ini?')">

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
                                    Belum ada data service.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small>
                    Menampilkan {{ $services->firstItem() ?? 0 }}
                    sampai {{ $services->lastItem() ?? 0 }}
                    dari {{ $services->total() }} service
                </small>

                <div>
                    @if($services->onFirstPage())
                        <span class="btn btn-sm btn-secondary disabled">Previous</span>
                    @else
                        <a href="{{ $services->previousPageUrl() }}"
                           class="btn btn-sm btn-secondary">Previous</a>
                    @endif

                    @foreach($services->getUrlRange(1, $services->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                           class="btn btn-sm {{ $services->currentPage() == $page ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    @if($services->hasMorePages())
                        <a href="{{ $services->nextPageUrl() }}"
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