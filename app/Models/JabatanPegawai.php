<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JabatanPegawai extends Model
{
    protected $table = 'jabatan_pegawai';

    protected $fillable = [
        'pegawai_nip',
        'jabatan_kode',
        'tanggal_mulai',
        'status',
    ];

    /**
     * Get the associated Pegawai details.
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_nip', 'nip');
    }

    /**
     * Get the associated Jabatan details.
     */
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_kode', 'kode_jabatan');
    }
}
