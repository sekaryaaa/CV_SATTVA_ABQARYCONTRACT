<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berandas extends Model
{
    use HasFactory;

    protected $table = 'berandas';

    protected $fillable = [
        'slogan_utama',
        'sub_slogan',
        'gambar_hero',
    ];
}
