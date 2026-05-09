<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pensiun extends Model
{
    protected $table = 'pensiuns';
    protected $fillable = [
        'eselonId',
        'esselon',
        'golongan',
        'tanggal_pensiun',
        'sk_pensiun',
        'keterangan'
    ];
    

    public function eselon()
    {
        return $this->belongsTo(Eselon::class, 'eselonId', 'id');
    }
}
