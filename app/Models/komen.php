<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class komen extends Model
{
    protected $table = 'komen';
    protected $primaryKey = 'komen_id';

    protected $fillable = [
        'nama',
        'email',
        'isi',
        'rating',
        'proyek_id'
    ];

    // Tulis relasi balik ini agar index ulasan tidak error/kosong saat memanggil nama proyek
    public function proyek()
    {
        return $this->belongsTo(proyek::class, 'proyek_id', 'proyek_id');
    }

    public function balasan()
    {
        return $this->hasOne(komen_admin::class, 'komen_id');
    }
}
