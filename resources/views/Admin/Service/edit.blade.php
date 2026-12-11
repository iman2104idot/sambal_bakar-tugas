@extends('Admin.template')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3>Edit Service</h3>
        <p class="text-muted">Perbarui informasi layanan.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.service.update', $service->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Service</label>
                    <input type="text"
                           name="nama_service"
                           class="form-control"
                           value="{{ old('nama_service', $service->nama_service) }}"
                           required>

                    @error('nama_service')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi"
                              rows="5"
                              class="form-control"
                              required>{{ old('deskripsi', $service->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Service</label>

                    @if($service->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $service->gambar) }}"
                                 width="150"
                                 style="object-fit: cover;">
                        </div>
                    @endif

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>

                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select" required>
                        <option value="Aktif"
                            {{ old('status', $service->status) == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ old('status', $service->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.service.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection