@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="card bg-primary text-white mb-4 shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fs-1 font-weight-bold">{{ $totalPegawai }}</h3>
                    <p class="mb-0">Total Pegawai</p>
                </div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
            <div class="card-footer bg-primary-dark d-flex align-items-center justify-content-between py-2 border-0">
                <a href="{{ route('pegawai.index') }}" class="text-white text-decoration-none small">Lihat Detail <i class="bi bi-arrow-right-circle"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="card bg-success text-white mb-4 shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fs-1 font-weight-bold">{{ $totalJabatan }}</h3>
                    <p class="mb-0">Total Jabatan</p>
                </div>
                <i class="bi bi-briefcase fs-1 opacity-50"></i>
            </div>
            <div class="card-footer bg-success-dark d-flex align-items-center justify-content-between py-2 border-0">
                <a href="{{ route('jabatan.index') }}" class="text-white text-decoration-none small">Lihat Detail <i class="bi bi-arrow-right-circle"></i></a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="card bg-warning text-white mb-4 shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fs-1 font-weight-bold">{{ $totalJabatanPegawai }}</h3>
                    <p class="mb-0">Jabatan Pegawai</p>
                </div>
                <i class="bi bi-diagram-3 fs-1 opacity-50"></i>
            </div>
            <div class="card-footer bg-warning-dark d-flex align-items-center justify-content-between py-2 border-0">
                <a href="{{ route('jabatan_pegawai.index') }}" class="text-white text-decoration-none small">Lihat Detail <i class="bi bi-arrow-right-circle"></i></a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="card bg-danger text-white mb-4 shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fs-1 font-weight-bold">{{ $totalUser }}</h3>
                    <p class="mb-0">Pengguna Sistem</p>
                </div>
                <i class="bi bi-person-gear fs-1 opacity-50"></i>
            </div>
            <div class="card-footer bg-danger-dark d-flex align-items-center justify-content-between py-2 border-0">
                <a href="{{ route('users.index') }}" class="text-white text-decoration-none small">Lihat Detail <i class="bi bi-arrow-right-circle"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title font-weight-bold mb-0">Selamat Datang di SIPegawai</h5>
            </div>
            <div class="card-body text-secondary">
                <p>Sistem Informasi Kepegawaian (SIPegawai) mempermudah Anda dalam mengelola data pegawai, jabatan, penugasan jabatan, serta akun akses masuk ke dalam sistem.</p>
                <hr class="my-4">
                <div class="row">
                    <div class="col-md-4">
                        <h6 class="font-weight-bold text-dark"><i class="bi bi-person-add text-primary me-2"></i>Tambah Pegawai</h6>
                        <p class="small">Daftarkan data diri pegawai baru terlebih dahulu di modul Data Pegawai.</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="font-weight-bold text-dark"><i class="bi bi-shield-lock text-success me-2"></i>Buat Akun Login</h6>
                        <p class="small">Hubungkan data pegawai dengan username dan password pada modul Manajemen User.</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="font-weight-bold text-dark"><i class="bi bi-award text-warning me-2"></i>Tetapkan Jabatan</h6>
                        <p class="small">Pasangkan pegawai dengan jenis jabatan serta pantau gajinya pada modul Jabatan Pegawai.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
