<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TileProperty extends Model
{
    use HasFactory;
    protected $table = 'tile_properties';
    
    protected $fillable = [
        'data_spasial_id', 'tile_type', 'minzoom', 'maxzoom', 
        'tile_format', 'tile_scheme'
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
}