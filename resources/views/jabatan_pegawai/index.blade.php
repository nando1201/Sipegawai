@extends('layouts.app')

@section('title', 'Jabatan Pegawai')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 font-weight-bold text-dark">Penugasan Jabatan Pegawai</h4>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('jabatan_pegawai.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tetapkan Jabatan
    </a>
    @endif
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h6 class="card-title mb-0 font-weight-bold text-secondary">Daftar Penugasan</h6>
        <form action="{{ route('jabatan_pegawai.index') }}" method="GET" class="d-flex" style="width: 250px;">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, NIP, jabatan..." value="{{ $search }}">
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
                    <th>NIP</th>
                    <th>Nama Pegawai</th>
                    <th>Jabatan</th>
                    <th>Tanggal Mulai</th>
                    <th>Status</th>
                    @if(Auth::user()->isAdmin())
                    <th class="text-center" style="width: 150px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($jabatanPegawais as $jp)
                    <tr>
                        <td class="font-weight-medium text-secondary">{{ $jp->pegawai_nip }}</td>
                        <td class="font-weight-bold">{{ $jp->pegawai ? $jp->pegawai->nama_lengkap : 'Pegawai Tidak Ditemukan' }}</td>
                        <td>{{ $jp->jabatan ? $jp->jabatan->nama_jabatan : 'Jabatan Tidak Ditemukan' }}</td>
                        <td>{{ \Carbon\Carbon::parse($jp->tanggal_mulai)->format('d M Y') }}</td>
                        <td>
                            @if($jp->status === 'Aktif')
                                <span class="badge bg-success-subtle text-success-emphasis px-2 py-1 rounded-pill">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary-emphasis px-2 py-1 rounded-pill">Nonaktif</span>
                            @endif
                        </td>
                        @if(Auth::user()->isAdmin())
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('jabatan_pegawai.edit', $jp->id) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('jabatan_pegawai.destroy', $jp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penugasan ini?')">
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
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Tidak ada data penugasan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jabatanPegawais->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $jabatanPegawais->appends(['search' => $search])->links() }}
        </div>
    @endif
</div>
@endsection
