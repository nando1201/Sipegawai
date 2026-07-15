# SIPegawai (Sistem Informasi Kepegawaian)

SIPegawai adalah sistem informasi berbasis web yang dirancang untuk mengelola data pegawai, penugasan jabatan, dan akun akses pengguna sistem. Proyek ini dibangun menggunakan **Laravel** (Backend & Frontend) dengan sentuhan desain premium menggunakan **AdminLTE v4** (berbasis **Bootstrap 5**).

---

## Fitur Utama

Sistem ini terdiri dari 5 modul fungsional:
1.  **Modul Login**: Masuk menggunakan username dan password.
2.  **Modul User**: Mengelola akun akses sistem (CRUD username, email, NIP, dan password). Akun user terhubung secara 1-to-1 dengan data pegawai.
3.  **Modul Pegawai**: Mengelola biodata lengkap pegawai (NIP, nama lengkap, email, nomor HP, tanggal lahir, jenis kelamin, dan alamat terperinci: jalan, RT, RW, kelurahan, kota, provinsi, kode pos).
4.  **Modul Jabatan**: Mengelola data jenis posisi/pekerjaan (kode jabatan, nama jabatan, dan gaji jabatan).
5.  **Modul Jabatan Pegawai**: Mengelola penugasan jabatan bagi pegawai beserta tanggal mulai menjabat dan status penugasan (Aktif/Nonaktif).

---

## Desain Database

Database menggunakan MySQL dengan nama `db_satu`. Struktur relasinya adalah sebagai sebagai berikut:

*   **`pegawais`**: Berisi biodata pegawai dengan `nip` sebagai *Primary Key* (String).
*   **`users`**: Berisi kredensial akun login pengguna, terhubung dengan `pegawais.nip` (1-to-1 relationship).
*   **`jabatans`**: Berisi daftar jabatan dengan `kode_jabatan` sebagai *Primary Key* (String).
*   **`jabatan_pegawai`**: Tabel pivot penghubung banyak-ke-banyak (many-to-many) antara `pegawais` dan `jabatans` dengan kolom tambahan `tanggal_mulai` dan `status` ('Aktif', 'Nonaktif').

---

## Cara Instalasi & Menjalankan Proyek

### Prasyarat
*   PHP >= 8.2 (dilengkapi extension pdo_mysql, openssl, dll.)
*   Composer
*   MySQL Server (misalnya XAMPP)

### Langkah-langkah

1.  **Clone / Unduh Proyek**
    Letakkan folder proyek ini di direktori lokal Anda (misalnya `D:/..tugas kuliah/Semester 2/Sipegawai`).

2.  **Instal Dependensi PHP**
    Buka command prompt / terminal di folder proyek dan jalankan:
    ```bash
    composer install
    ```

3.  **Konfigurasi Environment**
    Salin file `.env.example` menjadi `.env` jika belum ada:
    ```bash
    cp .env.example .env
    ```
    Pastikan pengaturan database di file `.env` sudah benar:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=db_satu
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Migrasi Database dan Seed Awal**
    Jalankan perintah berikut untuk membuat tabel baru dan mengisi data awal (seeding) otomatis:
    ```bash
    php artisan migrate:fresh --seed
    ```

6.  **Jalankan Development Server**
    ```bash
    php artisan serve
    ```
    Buka peramban (browser) dan akses alamat `http://127.0.0.1:8000/login`.

---

## Akun Demo Pengujian

Setelah berhasil menjalankan seeder database, tersedia dua akun berikut:

| Akun | Username | Password | Peran |
|------|----------|----------|-------|
| Administrator | `admin` | `password` | Admin (Akses Penuh) |
| Pegawai Biasa | `user` | `password` | User (Hanya Lihat) |

### Hak Akses Berdasarkan Peran

| Fitur | Admin | User |
|-------|-------|------|
| Login | ✅ | ✅ |
| Lihat Daftar Pegawai | ✅ | ✅ |
| Tambah / Edit / Hapus Pegawai | ✅ | ❌ |
| Lihat Daftar Jabatan | ✅ | ✅ |
| Tambah / Edit / Hapus Jabatan | ✅ | ❌ |
| Lihat Penugasan Jabatan Pegawai | ✅ | ✅ |
| Tambah / Edit / Hapus Penugasan | ✅ | ❌ |
| Manajemen User | ✅ | ❌ |
