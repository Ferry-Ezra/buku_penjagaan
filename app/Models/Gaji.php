<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Gaji extends Model
{
    use Notifiable;

    protected $table = 'gajis';

    protected $fillable = [
        'eselonId',
        'golongan_lama',
        'tmt_lama',
        'gaji_pokok_lama',
        'masa_kerja_thn_lama',
        'masa_kerja_bln_lama',
        'jabatan_lama',
        'unit_kerja_lama',
        'tanggal_diusulkan',
        'no_surat_diusulkan',
        'tanggal_surat_kgb',
        'no_surat_kgb',
        'tmt_kgb',
        'golongan_baru',
        'gaji_pokok_baru',
        'masa_kerja_thn_baru',
        'masa_kerja_bln_baru',
        'jabatan_baru',
        'sk_gaji',
        'unit_kerja_baru',
    ];

    public function eselon()
    {
        return $this->belongsTo(Eselon::class, 'eselonId', 'id');
    }

    public function naikGaji() {
        return $this->gaji_pokok_baru - $this->gaji_pokok_lama;
    }
    
}
