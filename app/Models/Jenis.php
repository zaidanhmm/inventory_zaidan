<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jenis extends Model
{
    protected $fillable = [
        'nama_jenis'
    ];

    public function jenis()
    {
        return $this->belongsTo(jenis::class,'id_jenis','id');
    }
}
