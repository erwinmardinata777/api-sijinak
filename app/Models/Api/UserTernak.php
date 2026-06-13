<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class UserTernak extends Model
{
    protected $table    = 'tbl_user';
    public    $timestamps = false;
    protected $guarded  = [];
}