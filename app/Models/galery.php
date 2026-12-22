<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class galery extends Model
{
    protected $table = 'galeries';

    protected $fillable = [
        'judul',
        'deskripsi',
        'cover_path',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(galery_detail::class, 'galery_id');
    }
}
