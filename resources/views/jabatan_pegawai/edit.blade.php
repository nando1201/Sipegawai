@extends('layouts.app')

@section('title', 'Edit Penugasan')

@section('content')
<div class="mb-3">
    <a href="{{ route('jabatan_pegawai.index') }}" class="text-decoration-none small text-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Penugasan
    </a>
    <h4 class="mb-0 font-weight-bold text-dark mt-2">Edit Penugasan Jabatan</h4>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="card-title mb-0 font-weight-bold text-primary">Formulir Edit Penugasan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('jabatan_pegawai.update', $jabatanPegawai->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Pegawai NIP -->
                    <div class="mb-3">
                        <label for="pegawai_nip" class="form-label font-weight-medium small">Pegawai</label>
                        <select name="pegawai_nip" id="pegawai_nip" class="form-select @error('pegawai_nip') is-invalid @enderror" required>
                            @foreach($pegawais as $pegawai)
                                <option value="{{ $pegawai->nip }}" {{ old('pegawai_nip', $jabatanPegawai->pegawai_nip) === $pegawai->nip ? 'selected' : '' }}>
                                    {{ $pegawai->nip }} - {{ $pegawai->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        @error('pegawai_nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jabatan Kode -->
                    <div class="mb-3">
                        <label for="jabatan_kode" class="form-label font-weight-medium small">Jabatan</label>
                        <select name="jabatan_kode" id="jabatan_kode" class="form-select @error('jabatan_kode') is-invalid @enderror" required>
                            @foreach($jabatans as $jabatan)
                                <option value="{{ $jabatan->kode_jabatan }}" {{ old('jabatan_kode', $jabatanPegawai->jabatan_kode) === $jabatan->kode_jabatan ? 'selected' : '' }}>
                                    {{ $jabatan->nama_jabatan }} (Rp {{ number_format($jabatan->gaji_jabatan, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('jabatan_kode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label font-weight-medium small">Tanggal Mulai menjabat</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', $jabatanPegawai->tanggal_mulai) }}" required>
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label font-weight-medium small">Status Jabatan</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Aktif" {{ old('status', $jabatanPegawai->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ old('status', $jabatanPegawai->status) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        <small class="text-muted d-block mt-1">Mengaktifkan penugasan ini secara otomatis menonaktifkan penugasan lain bagi pegawai yang sama.</small>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="text-end">
                        <a href="{{ route('jabatan_pegawai.index') }}" class="btn btn-outline-secondary btn-sm me-2">Batal</a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-save"></i> Perbarui Penugasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
