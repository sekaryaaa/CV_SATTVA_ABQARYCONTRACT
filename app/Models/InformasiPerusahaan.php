<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiPerusahaan extends Model
{
    use HasFactory;

    protected $table = 'informasi_perusahaan';

    protected $fillable = [
        'judul',
        'deskripsi',
    ];
}
