@extends('layouts.app')

@section('title', 'Data Jabatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 font-weight-bold text-dark">Data Jabatan</h4>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Jabatan
    </a>
    @endif
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h6 class="card-title mb-0 font-weight-bold text-secondary">Daftar Jabatan</h6>
        <form action="{{ route('jabatan.index') }}" method="GET" class="d-flex" style="width: 250px;">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama..." value="{{ $search }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 200px;">Kode Jabatan</th>
                    <th>Nama Jabatan</th>
                    <th>Gaji Jabatan</th>
                    @if(Auth::user()->isAdmin())
                    <th class="text-center" style="width: 150px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($jabatans as $jabatan)
                    <tr>
                        <td class="font-weight-bold">{{ $jabatan->kode_jabatan }}</td>
                        <td>{{ $jabatan->nama_jabatan }}</td>
                        <td class="text-success font-weight-medium">
                            Rp {{ number_format($jabatan->gaji_jabatan, 0, ',', '.') }}
                        </td>
                        @if(Auth::user()->isAdmin())
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('jabatan.edit', $jabatan->kode_jabatan) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('jabatan.destroy', $jabatan->kode_jabatan) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jabatan ini? Hubungan dengan pegawai yang memiliki jabatan ini juga akan terpengaruh.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Tidak ada data jabatan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jabatans->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $jabatans->appends(['search' => $search])->links() }}
        </div>
    @endif
</div>
@endsection
