<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyekDetail extends Model
{
    protected $table = 'proyek_detail';

    protected $fillable = [
        'proyek_id',
        'style',
        'ukuran_tanah',
        'luas_bangunan',
        'jumlah_kamar_tidur',
        'jumlah_kamar_mandi',
        'jumlah_powder_room',
        'jumlah_maid_room',
        'jumlah_mobil',
        'jumlah_lantai',
        'daya_listrik',
        'sumber_air',
        'material_utama',
        'keterangan_lain'
    ];

    public function proyek()
    {
        // PERBAIKAN: Ubah Proyek::class menjadi proyek::class (sesuai nama class model induk)
        return $this->belongsTo(proyek::class, 'proyek_id', 'proyek_id');
    }
}
