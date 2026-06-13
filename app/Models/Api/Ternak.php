<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Ternak extends Model
{
    protected $table    = 'tbl_ternak';
    public    $timestamps = false;
    protected $guarded  = [];

    public function peternak()
    {
        return $this->belongsTo(Peternak::class, 'peternak_id', 'peternak_id');
    }

    public function statusTernak()
    {
        return $this->belongsTo(StatusTernak::class, 'status_id', 'status_id');
    }

    public function program()
    {
        return $this->belongsTo(ProgramTernak::class, 'program_id', 'program_id');
    }

    public function jenisTernak()
    {
        return $this->belongsTo(JenisTernak::class, 'jenis_ternak_id', 'jenis_ternak_id');
    }

    public function spesies()
    {
        return $this->belongsTo(Spesies::class, 'spesies_id', 'spesies_id');
    }

    public function warna()
    {
        return $this->belongsTo(Warna::class, 'warna_id', 'warna_id');
    }

    public function tanduk()
    {
        return $this->belongsTo(Tanduk::class, 'tanduk_id', 'tanduk_id');
    }

    public function pola()
    {
        return $this->belongsTo(Pola::class, 'pola_id', 'pola_id');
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

    public function tandaPusar()
    {
        return $this->hasMany(TandaPusar::class, 'regternak_id', 'regternak_id');
    }

    public function tandaTelinga()
    {
        return $this->hasMany(TandaTelinga::class, 'regternak_id', 'regternak_id');
    }
}