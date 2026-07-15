@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 font-weight-bold text-dark">Data Pegawai</h4>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Pegawai
    </a>
    @endif
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h6 class="card-title mb-0 font-weight-bold text-secondary">Daftar Pegawai</h6>
        <form action="{{ route('pegawai.index') }}" method="GET" class="d-flex" style="width: 250px;">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Cari NIP, nama, email..." value="{{ $search }}">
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
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    @if(Auth::user()->isAdmin())
                    <th class="text-center" style="width: 150px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($pegawais as $pegawai)
                    <tr>
                        <td class="font-weight-bold">{{ $pegawai->nip }}</td>
                        <td>{{ $pegawai->nama_lengkap }}</td>
                        <td>{{ $pegawai->email }}</td>
                        <td>{{ $pegawai->nomer_hp }}</td>
                        <td>
                            @if($pegawai->jenis_kelamin === 'Laki-laki')
                                <span class="badge bg-info-subtle text-info-emphasis px-2 py-1 rounded-pill">Laki-laki</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger-emphasis px-2 py-1 rounded-pill">Perempuan</span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ $pegawai->jalan }}, RT {{ $pegawai->rt }}/RW {{ $pegawai->rw }}, 
                            {{ $pegawai->kelurahan }}, {{ $pegawai->kota }}, 
                            {{ $pegawai->provinsi }} - {{ $pegawai->kode_pos }}
                        </td>
                        @if(Auth::user()->isAdmin())
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('pegawai.edit', $pegawai->nip) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('pegawai.destroy', $pegawai->nip) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pegawai ini?')">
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
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Tidak ada data pegawai ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pegawais->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $pegawais->appends(['search' => $search])->links() }}
        </div>
    @endif
</div>
@endsection
