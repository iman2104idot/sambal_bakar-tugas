@extends('Admin.template')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3>Tambah Service</h3>
        <p class="text-muted">Tambahkan layanan baru pada website.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.service.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Service</label>
                    <input type="text"
                           name="nama_service"
                           class="form-control"
                           value="{{ old('nama_service') }}"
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
                              required>{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Service</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select" required>
                        <option value="Aktif"
                            {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Service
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