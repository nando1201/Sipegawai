@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="mb-3">
    <a href="{{ route('users.index') }}" class="text-decoration-none small text-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar User
    </a>
    <h4 class="mb-0 font-weight-bold text-dark mt-2">Edit User</h4>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="card-title mb-0 font-weight-bold text-primary">Formulir Edit User</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="username" class="form-label font-weight-medium small">Username</label>
                        <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user->username) }}" placeholder="Masukkan Username" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label font-weight-medium small">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="Masukkan Email" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pegawai NIP selection (nullable) -->
                    <div class="mb-3">
                        <label for="nip" class="form-label font-weight-medium small">Hubungkan dengan Pegawai (Opsional)</label>
                        <select name="nip" id="nip" class="form-select @error('nip') is-invalid @enderror">
                            <option value="">-- Tidak Dihubungkan --</option>
                            @foreach($pegawais as $pegawai)
                                <option value="{{ $pegawai->nip }}" {{ old('nip', $user->nip) === $pegawai->nip ? 'selected' : '' }}>
                                    {{ $pegawai->nip }} - {{ $pegawai->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1">Menampilkan pegawai unassigned beserta pegawai yang saat ini terhubung.</small>
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label for="role" class="form-label font-weight-medium small">Peran / Role</label>
                        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User (Hanya Lihat)</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label font-weight-medium small">Password (Kosongkan jika tidak ingin diubah)</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password baru jika ingin mengubah">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="text-end">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm me-2">Batal</a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-save"></i> Perbarui User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
