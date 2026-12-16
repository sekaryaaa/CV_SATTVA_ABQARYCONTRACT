<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class proyek extends Model // Pastikan nama class sama dengan nama file fisik (.php) kamu
{
    protected $table = 'proyek';
    protected $primaryKey = 'proyek_id';

    protected $fillable = [
        'namaproyek',
        'kategoriproyek',
        'jenisproyek',
        'lokasi',
        'klien',
        'tanggalmulai',
        'tanggalselesai',
        'status',
        'persentase',
        'deskripsi',
        'gambarproyek',
        'video',
    ];

    public function karyawan()
    {
        return $this->belongsToMany(
            Karyawan::class,
            'proyek_karyawan',
            'proyek_id',
            'karyawan_id'
        );
    }

    public function detail()
    {
        return $this->hasOne(
            ProyekDetail::class,
            'proyek_id',
            'proyek_id'
        );
    }

    public function komen()
    {
        return $this->hasMany(komen::class, 'proyek_id', 'proyek_id');
    }

    public function likes()
    {
        return $this->hasMany(like::class, 'proyek_id', 'proyek_id');
    }

    public function galeri()
    {
        return $this->hasMany(ProyekGaleri::class, 'proyek_id', 'proyek_id');
    }
}
