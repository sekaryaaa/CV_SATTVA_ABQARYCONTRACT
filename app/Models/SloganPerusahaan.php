<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SloganPerusahaan extends Model
{
    use HasFactory;

    protected $table = 'slogan_perusahaan';

    protected $fillable = [
        'slogan',
        'sub_slogan',
        'gambar',
    ];
}
