<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class informasi extends Model
{
    protected $table = 'informasis';

    protected $fillable = [
        'judul',
        'slug',
        'isi',
        'gambar_path',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];
}
