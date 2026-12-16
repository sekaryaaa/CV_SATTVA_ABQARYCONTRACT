<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistik extends Model
{
    protected $table = 'statistik';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'nilai',
    ];
}
