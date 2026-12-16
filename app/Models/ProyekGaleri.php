<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyekGaleri extends Model
{
    protected $table = 'proyek_galeri';
    protected $fillable = ['proyek_id', 'foto'];

    public function proyek()
    {
        return $this->belongsTo(proyek::class, 'proyek_id', 'proyek_id');
    }
}
