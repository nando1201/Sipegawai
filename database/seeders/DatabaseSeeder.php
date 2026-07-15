<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\JabatanPegawai;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed admin Pegawai
        Pegawai::create([
            'nip' => '123456',
            'nama_lengkap' => 'Administrator Sipegawai',
            'jalan' => 'Jl. Jenderal Sudirman No. 12',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'Gelora',
            'kota' => 'Jakarta Pusat',
            'provinsi' => 'DKI Jakarta',
            'kode_pos' => '10270',
            'email' => 'admin@sipegawai.com',
            'tanggal_lahir' => '1990-01-01',
            'nomer_hp' => '081234567890',
            'jenis_kelamin' => 'Laki-laki',
        ]);

        // 2. Seed admin User account (role = admin)
        User::create([
            'username' => 'admin',
            'email' => 'admin@sipegawai.com',
            'nip' => '123456',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 3. Seed regular Pegawai
        Pegawai::create([
            'nip' => '654321',
            'nama_lengkap' => 'Budi Santoso',
            'jalan' => 'Jl. Kebon Jeruk No. 7',
            'rt' => '003',
            'rw' => '001',
            'kelurahan' => 'Kebon Jeruk',
            'kota' => 'Jakarta Barat',
            'provinsi' => 'DKI Jakarta',
            'kode_pos' => '11530',
            'email' => 'budi@sipegawai.com',
            'tanggal_lahir' => '1995-06-15',
            'nomer_hp' => '082198765432',
            'jenis_kelamin' => 'Laki-laki',
        ]);

        // 4. Seed regular User account (role = user)
        User::create([
            'username' => 'user',
            'email' => 'budi@sipegawai.com',
            'nip' => '654321',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 5. Seed Jabatans
        Jabatan::create([
            'kode_jabatan' => 'DIR',
            'nama_jabatan' => 'Direktur Utama',
            'gaji_jabatan' => 25000000,
        ]);

        Jabatan::create([
            'kode_jabatan' => 'MGR',
            'nama_jabatan' => 'Manajer Operasional',
            'gaji_jabatan' => 12000000,
        ]);

        Jabatan::create([
            'kode_jabatan' => 'STF',
            'nama_jabatan' => 'Staff IT Support',
            'gaji_jabatan' => 6000000,
        ]);

        // 6. Seed JabatanPegawai assignments
        JabatanPegawai::create([
            'pegawai_nip' => '123456',
            'jabatan_kode' => 'DIR',
            'tanggal_mulai' => '2026-01-01',
            'status' => 'Aktif',
        ]);

        JabatanPegawai::create([
            'pegawai_nip' => '654321',
            'jabatan_kode' => 'STF',
            'tanggal_mulai' => '2026-03-01',
            'status' => 'Aktif',
        ]);
    }
}
