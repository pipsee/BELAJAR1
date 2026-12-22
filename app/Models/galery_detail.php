<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class galery_detail extends Model
{
    protected $table = 'galery_details';

    protected $fillable = [
        'galery_id',
        'file_path',
        'caption',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function galery(): BelongsTo
    {
        return $this->belongsTo(galery::class, 'galery_id');
    }
}
