<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Peternak extends Model
{
    protected $table    = 'tbl_peternak';
    public    $timestamps = false;
    protected $guarded  = [];

    // Relasi
    public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class, 'pekerjaan', 'pekerjaan');
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kab::class, 'kabupaten', 'kab_id');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kec::class, 'kecamatan', 'kec_id');
    }

    public function kelurahan()
    {
        return $this->belongsTo(Kel::class, 'kelurahan', 'kel_id');
    }

    public function ternaks()
    {
        return $this->hasMany(Ternak::class, 'peternak_id', 'peternak_id');
    }
}