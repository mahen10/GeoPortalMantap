<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LayerStat extends Model
{
    use HasFactory;
    protected $table = 'layer_stats';

    protected $fillable = [
        'data_spasial_id', 'views', 'downloads', 
        'last_viewed_at', 'last_downloaded_at'
    ];

    protected $casts = [
        'last_viewed_at' => 'datetime',
        'last_downloaded_at' => 'datetime',
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
}