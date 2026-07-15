<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatans';
    protected $primaryKey = 'kode_jabatan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_jabatan',
        'nama_jabatan',
        'gaji_jabatan',
    ];

    /**
     * Get the Pegawais (employees) assigned to this position.
     */
    public function pegawais()
    {
        return $this->belongsToMany(Pegawai::class, 'jabatan_pegawai', 'jabatan_kode', 'pegawai_nip')
                    ->withPivot('id', 'tanggal_mulai', 'status')
                    ->withTimestamps();
    }
}
