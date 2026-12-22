<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class organisasi extends Model
{
    protected $table = 'organisasis';

    protected $fillable = [
        'nama_organisasi',
        'deskripsi',
        'nama_ketua',
        'periode_mulai',
        'periode_selesai',
        'logo_path',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
    ];
}
