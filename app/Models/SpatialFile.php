<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpatialFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'spatial_files';

    protected $casts = [
        'properties' => 'array',
    ];

    public function dataSpasial(): BelongsTo
    {
        return $this->belongsTo(DataSpasial::class, 'data_spasial_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by')->withDefault();
    }
}