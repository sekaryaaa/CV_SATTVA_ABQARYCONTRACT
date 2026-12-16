<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProsesKerja extends Model
{
    use HasFactory;

    protected $table = 'proseskerja';

    protected $fillable = [
        'nomor_step',
        'judul',
        'deskripsi',
    ];
}
