@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 font-weight-bold text-dark">Manajemen User</h4>
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah User
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h6 class="card-title mb-0 font-weight-bold text-secondary">Daftar Akun Pengguna</h6>
        <form action="{{ route('users.index') }}" method="GET" class="d-flex" style="width: 250px;">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Cari username, email..." value="{{ $search }}">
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
                    <th>Username</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>NIP Terhubung</th>
                    <th>Nama Lengkap Pegawai</th>
                    <th class="text-center" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="font-weight-bold text-dark">{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge bg-danger-subtle text-danger-emphasis px-2 py-1 rounded-pill"><i class="bi bi-shield-check me-1"></i>Admin</span>
                            @else
                                <span class="badge bg-info-subtle text-info-emphasis px-2 py-1 rounded-pill"><i class="bi bi-eye me-1"></i>User</span>
                            @endif
                        </td>
                        <td>
                            @if($user->nip)
                                <span class="badge bg-primary-subtle text-primary-emphasis">{{ $user->nip }}</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis">Tidak Terhubung</span>
                            @endif
                        </td>
                        <td>{{ $user->pegawai ? $user->pegawai->nama_lengkap : '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if(Auth::id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-outline-secondary btn-sm" title="Akun Anda Sendiri" disabled>
                                        <i class="bi bi-slash-circle"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Tidak ada data user ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->appends(['search' => $search])->links() }}
        </div>
    @endif
</div>
@endsection
