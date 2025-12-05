<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SatelliteBand extends Model
{
    use HasFactory;

    protected $table = 'satellite_bands';

    protected $casts = [
        'properties' => 'array',
    ];

    public function dataSpasial(): BelongsTo
    {
        return $this->belongsTo(DataSpasial::class, 'data_spasial_id');
    }
}