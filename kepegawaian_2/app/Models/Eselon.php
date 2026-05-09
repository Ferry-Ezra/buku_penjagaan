<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Eselon extends Model
{

    use Notifiable;
    
    protected $table = 'eselons';
    
    protected $fillable = [
        'nip',
        'nama',
        'golongan',
        'esselon',
        'tanggal_lahir',
        'usia_pensiun',
        'tanggal_pensiun',
        'status_pensiun'
    ];

    public function cuti()
    {
        return $this->hasOne(Cuti::class, 'eselonId', 'id');
    }

    public function pangkat()
    {
        return $this->hasOne(Pangkat::class, 'eselonId', 'id');
    }

    public function gaji()
    {
        return $this->hasOne(Gaji::class, 'eselonId', 'id');
    }

    public function pensiun()
    {
        return $this->hasMany(Pensiun::class, 'eselonId', 'id');
    }

    public function mutasi()
    {
        return $this->hasMany(Mutasi::class, 'eselonId', 'id');
    }
}
