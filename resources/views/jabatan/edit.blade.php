@extends('layouts.app')

@section('title', 'Edit Jabatan')

@section('content')
<div class="mb-3">
    <a href="{{ route('jabatan.index') }}" class="text-decoration-none small text-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Jabatan
    </a>
    <h4 class="mb-0 font-weight-bold text-dark mt-2">Edit Jabatan</h4>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="card-title mb-0 font-weight-bold text-primary">Formulir Edit Jabatan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('jabatan.update', $jabatan->kode_jabatan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Kode Jabatan -->
                    <div class="mb-3">
                        <label for="kode_jabatan" class="form-label font-weight-medium small text-muted">Kode Jabatan (Tidak dapat diubah)</label>
                        <input type="text" name="kode_jabatan" id="kode_jabatan" class="form-control bg-light" value="{{ $jabatan->kode_jabatan }}" readonly>
                    </div>

                    <!-- Nama Jabatan -->
                    <div class="mb-3">
                        <label for="nama_jabatan" class="form-label font-weight-medium small">Nama Jabatan</label>
                        <input type="text" name="nama_jabatan" id="nama_jabatan" class="form-control @error('nama_jabatan') is-invalid @enderror" value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}" placeholder="Contoh: Direktur Utama" required>
                        @error('nama_jabatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gaji Jabatan -->
                    <div class="mb-3">
                        <label for="gaji_jabatan" class="form-label font-weight-medium small">Gaji Jabatan (Rupiah)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="gaji_jabatan" id="gaji_jabatan" class="form-control @error('gaji_jabatan') is-invalid @enderror" value="{{ old('gaji_jabatan', $jabatan->gaji_jabatan) }}" placeholder="Contoh: 10000000" min="0" required>
                            @error('gaji_jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="text-end">
                        <a href="{{ route('jabatan.index') }}" class="btn btn-outline-secondary btn-sm me-2">Batal</a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-save"></i> Perbarui Jabatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
