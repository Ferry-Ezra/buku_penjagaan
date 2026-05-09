<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuti extends Model
{
    protected $table = 'cutis';

    protected $fillable = [
        'eselonId',
        'golongan',
        'jenis_cuti',
        'tanggal_mulai_cuti',
        'tanggal_selesai_cuti',
        'jumlah_cuti',
        'sisa_cuti',
        'no_persetujuan_cuti',
        'tanggal_surat_persetujuan',
        'sk_cuti',
        'keterangan'
    ];
    
    public function eselon()
    {
        return $this->belongsTo(Eselon::class, 'eselonId', 'id');
    }
    
}
