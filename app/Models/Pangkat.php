<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class Pangkat extends Model
{
    use Notifiable;
    protected $table = 'pangkats';

    protected $fillable = [
        'eselonId',
        'golongan_lama',
        'tmt_lama',
        'gaji_pokok_lama',
        'masa_kerja_thn_lama',
        'masa_kerja_bln_lama',
        'jabatan_lama',
        'unit_kerja_lama',
        'no_surat_usulan',
        'tanggal_surat_usulan',
        'tanggal_surat_realisasi',
        'no_surat_realisasi',
        'tmt_realisasi',
        'golongan_realisasi',
        'gaji_pokok_realisasi',
        'masa_kerja_thn_realisasi',
        'masa_kerja_bln_realisasi',
        'jabatan_realisasi',
        'unit_kerja_realisasi',
        'pejabat',
        'sk_pangkat',
        'keterangan'
    ];
    public function eselon()
    {
        return $this->belongsTo(Eselon::class, 'eselonId', 'id');
    }

    public function naikGolongan()
    {
        $golonganMap = [
            'Golongan 1A' => 'Golongan 1B', 'Golongan 1B' => 'Golongan 1C', 'Golongan 1C' => 'Golongan 1D', 'Golongan 1D' => 'Golongan 2A',
            'Golongan 2A' => 'Golongan 2B', 'Golongan 2B' => 'Golongan 2C', 'Golongan 2C' => 'Golongan 2d', 'Golongan 2d' => 'Golongan 3A',
            'Golongan 3A' => 'Golongan 3B', 'Golongan 3B' => 'Golongan 3C', 'Golongan 3C' => 'Golongan 3D', 'Golongan 3D' => 'Golongan 4A',
            'Golongan 4A' => 'Golongan 4B', 'Golongan 4B' => 'Golongan 4C', 'Golongan 4C' => 'Golongan 4D', 'Golongan 4D' => 'Golongan 4D',
        ];
        return $golonganMap[$this->golongan_realisasi] ?? $this->golongan_realisasi;
    }
}
