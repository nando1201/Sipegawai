<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\JabatanPegawaiController;
use App\Http\Controllers\UserController;
use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\User;
use App\Models\JabatanPegawai;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', function () {
        $totalPegawai = Pegawai::count();
        $totalJabatan = Jabatan::count();
        $totalUser = User::count();
        $totalJabatanPegawai = JabatanPegawai::where('status', 'Aktif')->count();

        return view('dashboard', compact('totalPegawai', 'totalJabatan', 'totalUser', 'totalJabatanPegawai'));
    })->name('dashboard');

    // === Pegawai: index (all) | create/store/edit/update/destroy (admin only) ===
    Route::get('pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::middleware('admin')->group(function () {
        Route::get('pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
        Route::post('pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
        Route::get('pegawai/{pegawai}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
        Route::put('pegawai/{pegawai}', [PegawaiController::class, 'update'])->name('pegawai.update');
        Route::delete('pegawai/{pegawai}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
    });

    // === Jabatan: index (all) | write ops (admin only) ===
    Route::get('jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
    Route::middleware('admin')->group(function () {
        Route::get('jabatan/create', [JabatanController::class, 'create'])->name('jabatan.create');
        Route::post('jabatan', [JabatanController::class, 'store'])->name('jabatan.store');
        Route::get('jabatan/{jabatan}/edit', [JabatanController::class, 'edit'])->name('jabatan.edit');
        Route::put('jabatan/{jabatan}', [JabatanController::class, 'update'])->name('jabatan.update');
        Route::delete('jabatan/{jabatan}', [JabatanController::class, 'destroy'])->name('jabatan.destroy');
    });

    // === Jabatan Pegawai: index (all) | write ops (admin only) ===
    Route::get('jabatan_pegawai', [JabatanPegawaiController::class, 'index'])->name('jabatan_pegawai.index');
    Route::middleware('admin')->group(function () {
        Route::get('jabatan_pegawai/create', [JabatanPegawaiController::class, 'create'])->name('jabatan_pegawai.create');
        Route::post('jabatan_pegawai', [JabatanPegawaiController::class, 'store'])->name('jabatan_pegawai.store');
        Route::get('jabatan_pegawai/{jabatanPegawai}/edit', [JabatanPegawaiController::class, 'edit'])->name('jabatan_pegawai.edit');
        Route::put('jabatan_pegawai/{jabatanPegawai}', [JabatanPegawaiController::class, 'update'])->name('jabatan_pegawai.update');
        Route::delete('jabatan_pegawai/{jabatanPegawai}', [JabatanPegawaiController::class, 'destroy'])->name('jabatan_pegawai.destroy');
    });

    // === Users: entire resource admin only ===
    Route::middleware('admin')->resource('users', UserController::class);
});
