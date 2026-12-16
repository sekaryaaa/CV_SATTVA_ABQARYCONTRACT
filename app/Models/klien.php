<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class klien extends Model
{
    protected $table = 'klien';

    protected $fillable = [
        'nama',
        'logo',
    ];
}
