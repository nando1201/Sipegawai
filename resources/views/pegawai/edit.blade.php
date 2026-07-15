@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
<div class="mb-3">
    <a href="{{ route('pegawai.index') }}" class="text-decoration-none small text-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Pegawai
    </a>
    <h4 class="mb-0 font-weight-bold text-dark mt-2">Edit Data Pegawai</h4>
</div>

<form action="{{ route('pegawai.update', $pegawai->nip) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">
        <!-- Data Diri -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="card-title mb-0 font-weight-bold text-primary">Informasi Data Diri</h6>
                </div>
                <div class="card-body">
                    <!-- NIP -->
                    <div class="mb-3">
                        <label for="nip" class="form-label font-weight-medium small text-muted">NIP (Tidak dapat diubah)</label>
                        <input type="text" name="nip" id="nip" class="form-control bg-light" value="{{ $pegawai->nip }}" readonly>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label font-weight-medium small">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap', $pegawai->nama_lengkap) }}" placeholder="Masukkan Nama Lengkap" required>
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label font-weight-medium small">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $pegawai->email) }}" placeholder="Masukkan Email" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <!-- Tanggal Lahir -->
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_lahir" class="form-label font-weight-medium small">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir) }}" required>
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- No. HP -->
                        <div class="col-md-6 mb-3">
                            <label for="nomer_hp" class="form-label font-weight-medium small">No. HP</label>
                            <input type="text" name="nomer_hp" id="nomer_hp" class="form-control @error('nomer_hp') is-invalid @enderror" value="{{ old('nomer_hp', $pegawai->nomer_hp) }}" placeholder="Contoh: 08123456789" required>
                            @error('nomer_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="mb-3">
                        <label class="form-label font-weight-medium small d-block">Jenis Kelamin</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio" name="jenis_kelamin" id="jk_laki" value="Laki-laki" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) === 'Laki-laki' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="jk_laki">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio" name="jenis_kelamin" id="jk_perempuan" value="Perempuan" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) === 'Perempuan' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="jk_perempuan">Perempuan</label>
                        </div>
                        @error('jenis_kelamin')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Alamat -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="card-title mb-0 font-weight-bold text-primary">Informasi Alamat Lengkap</h6>
                </div>
                <div class="card-body">
                    <!-- Nama Jalan -->
                    <div class="mb-3">
                        <label for="jalan" class="form-label font-weight-medium small">Nama Jalan</label>
                        <input type="text" name="jalan" id="jalan" class="form-control @error('jalan') is-invalid @enderror" value="{{ old('jalan', $pegawai->jalan) }}" placeholder="Nama Jalan, Blok, No. Rumah" required>
                        @error('jalan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <!-- RT -->
                        <div class="col-md-6 mb-3">
                            <label for="rt" class="form-label font-weight-medium small">RT</label>
                            <input type="text" name="rt" id="rt" class="form-control @error('rt') is-invalid @enderror" value="{{ old('rt', $pegawai->rt) }}" placeholder="Contoh: 005" required>
                            @error('rt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- RW -->
                        <div class="col-md-6 mb-3">
                            <label for="rw" class="form-label font-weight-medium small">RW</label>
                            <input type="text" name="rw" id="rw" class="form-control @error('rw') is-invalid @enderror" value="{{ old('rw', $pegawai->rw) }}" placeholder="Contoh: 002" required>
                            @error('rw')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Kelurahan -->
                        <div class="col-md-6 mb-3">
                            <label for="kelurahan" class="form-label font-weight-medium small">Kelurahan</label>
                            <input type="text" name="kelurahan" id="kelurahan" class="form-control @error('kelurahan') is-invalid @enderror" value="{{ old('kelurahan', $pegawai->kelurahan) }}" placeholder="Masukkan Kelurahan" required>
                            @error('kelurahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kota -->
                        <div class="col-md-6 mb-3">
                            <label for="kota" class="form-label font-weight-medium small">Kabupaten/Kota</label>
                            <input type="text" name="kota" id="kota" class="form-control @error('kota') is-invalid @enderror" value="{{ old('kota', $pegawai->kota) }}" placeholder="Masukkan Kota" required>
                            @error('kota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Provinsi -->
                        <div class="col-md-6 mb-3">
                            <label for="provinsi" class="form-label font-weight-medium small">Provinsi</label>
                            <input type="text" name="provinsi" id="provinsi" class="form-control @error('provinsi') is-invalid @enderror" value="{{ old('provinsi', $pegawai->provinsi) }}" placeholder="Masukkan Provinsi" required>
                            @error('provinsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kode Pos -->
                        <div class="col-md-6 mb-3">
                            <label for="kode_pos" class="form-label font-weight-medium small">Kode Pos</label>
                            <input type="text" name="kode_pos" id="kode_pos" class="form-control @error('kode_pos') is-invalid @enderror" value="{{ old('kode_pos', $pegawai->kode_pos) }}" placeholder="Kode Pos" required>
                            @error('kode_pos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="text-end">
        <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary btn-sm me-2">Batal</a>
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="bi bi-save"></i> Perbarui Data
        </button>
    </div>
</form>
@endsection
