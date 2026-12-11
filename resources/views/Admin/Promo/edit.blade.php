@extends('Admin.template')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3>Edit Promo</h3>
        <p class="text-muted">Perbarui informasi promo dan diskon.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.promo.update', $promo->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Promo</label>
                    <input type="text" name="nama_promo"
                           class="form-control"
                           value="{{ old('nama_promo', $promo->nama_promo) }}"
                           required>
                    @error('nama_promo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              class="form-control"
                              required>{{ old('deskripsi', $promo->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Diskon</label>
                        <select name="jenis_diskon" class="form-select" required>
                            <option value="persentase" {{ old('jenis_diskon', $promo->jenis_diskon) == 'persentase' ? 'selected' : '' }}>
                                Persentase (%)
                            </option>
                            <option value="nominal" {{ old('jenis_diskon', $promo->jenis_diskon) == 'nominal' ? 'selected' : '' }}>
                                Nominal (Rp)
                            </option>
                        </select>
                        @error('jenis_diskon')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nilai Diskon</label>
                        <input type="number" name="nilai_diskon"
                               class="form-control"
                               min="0" step="0.01"
                               value="{{ old('nilai_diskon', $promo->nilai_diskon) }}"
                               required>
                        @error('nilai_diskon')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai"
                               class="form-control"
                               value="{{ old('tanggal_mulai', $promo->tanggal_mulai->format('Y-m-d')) }}"
                               required>
                        @error('tanggal_mulai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Berakhir</label>
                        <input type="date" name="tanggal_berakhir"
                               class="form-control"
                               value="{{ old('tanggal_berakhir', $promo->tanggal_berakhir->format('Y-m-d')) }}"
                               required>
                        @error('tanggal_berakhir')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Promo</label>

                    @if($promo->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $promo->gambar) }}"
                                 width="150"
                                 style="object-fit: cover;">
                        </div>
                    @endif

                    <input type="file" name="gambar"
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
                        <option value="Aktif" {{ old('status', $promo->status) == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Tidak Aktif" {{ old('status', $promo->status) == 'Tidak Aktif' ? 'selected' : '' }}>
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

                    <a href="{{ route('admin.promo.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection