<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamaKegiatan extends Model
{
    protected $table = 'nama_kegiatan'; 
    protected $guarded = [];

    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class, 'nama_kegiatan_id');
    }
}
