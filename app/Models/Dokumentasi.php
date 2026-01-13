<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    protected $table = 'dokumentasi'; 
    protected $guarded = [];
    public $timestamps = true;

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function namaKegiatan()
    {
        return $this->belongsTo(NamaKegiatan::class, 'nama_kegiatan_id');
    }

    public function jenisDokumen()
    {
        return $this->belongsTo(JenisDokumen::class, 'jenis_dokumen_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
