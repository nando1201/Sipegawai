<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawais';
    protected $primaryKey = 'nip';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'jalan',
        'rt',
        'rw',
        'kelurahan',
        'kota',
        'provinsi',
        'kode_pos',
        'email',
        'tanggal_lahir',
        'nomer_hp',
        'jenis_kelamin',
    ];

    /**
     * Get the associated User account.
     */
    public function user()
    {
        return $this->hasOne(User::class, 'nip', 'nip');
    }

    /**
     * Get the Jabatans (positions) assigned to the employee.
     */
    public function jabatans()
    {
        return $this->belongsToMany(Jabatan::class, 'jabatan_pegawai', 'pegawai_nip', 'jabatan_kode')
                    ->withPivot('id', 'tanggal_mulai', 'status')
                    ->withTimestamps();
    }
}
