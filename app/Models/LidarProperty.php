<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LidarProperty extends Model
{
    use HasFactory;

    protected $table = 'lidar_properties';

    protected $casts = [
        'classification_stats' => 'array',
    ];

    public function dataSpasial(): BelongsTo
    {
        return $this->belongsTo(DataSpasial::class, 'data_spasial_id');
    }
}