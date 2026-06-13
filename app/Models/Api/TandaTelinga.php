<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class TandaTelinga extends Model
{
    protected $table    = 'tbl_tanda_telinga';
    public    $timestamps = false;
    protected $guarded  = [];

    public function ternak()
    {
        return $this->belongsTo(Ternak::class, 'regternak_id', 'regternak_id');
    }
}