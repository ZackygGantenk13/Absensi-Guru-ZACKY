<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZonaAbsensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'latitude',
        'longitude',
        'radius',
        'jam_masuk_mulai',
        'jam_masuk_selesai',
        'jam_pulang_mulai',
        'jam_pulang_selesai',
    ];
}

