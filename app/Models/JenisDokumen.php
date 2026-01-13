<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisDokumen extends Model
{
    protected $table = 'jenis_dokumen'; 
    protected $guarded = [];

    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class, 'jenis_dokumen_id');
    }
}
