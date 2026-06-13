<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class TandaPusar extends Model
{
    protected $table    = 'tbl_tanda_pusar';
    public    $timestamps = false;
    protected $guarded  = [];

    public function ternak()
    {
        return $this->belongsTo(Ternak::class, 'regternak_id', 'regternak_id');
    }

    public function pusar()
    {
        return $this->belongsTo(Pusar::class, 'pusar_id', 'pusar_id');
    }
}