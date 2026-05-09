<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    protected $table = 'mutasis';

    protected $fillable = [
        'eselonId',
        'golongan',
        'jabatan',
        'gaji_pokok',
        'tempat_tugas',
        'pejabat',
        'tanggal_sk',
        'no_sk',
        'tmt',
        'sk_mutasi',
        'keterangan',
        'unit_kerja',
        'sk_mutasi',
    ];

    public function eselon()
    {
        return $this->belongsTo(Eselon::class, 'eselonId', 'id');
    }
}
