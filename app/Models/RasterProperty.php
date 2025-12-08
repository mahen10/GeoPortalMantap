<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RasterProperty extends Model
{
    use HasFactory;
    protected $table = 'raster_properties';
    
    protected $fillable = [
        'data_spasial_id', 'width', 'height', 'pixel_size_x', 'pixel_size_y',
        'num_bands', 'bands', 'raster_type', 'interleave', 'compression'
    ];

    protected $casts = [
        'bands' => 'array',
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
}