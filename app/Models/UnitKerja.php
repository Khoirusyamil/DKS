<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    protected $table = 'unit_kerja'; 
    protected $guarded = [];

    public function users()
    {
        return $this->hasMany(User::class, 'unit_kerja_id');
    }

    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class, 'unit_kerja_id');
    }
}


