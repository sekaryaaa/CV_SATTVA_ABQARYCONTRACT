<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriKaryawan extends Model
{
    protected $table = 'galeri_karyawan';

    protected $fillable = [
        'judul',
        'deskripsi',
        'foto',
        'kategori',
    ];
}
