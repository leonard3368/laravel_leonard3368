<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RumahSakit extends Model
{
    protected $table = 'rumahsakit';
    protected $fillable = [
        'id',
        'nama',
        'alamat',
        'email',
        'telepon',
    ];
}
