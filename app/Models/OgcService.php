<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OgcService extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'ogc_services';

    protected $fillable = [
        'uuid', 'service_type', 'workspace', 'store_name', 'layer_name', 
        'endpoint_url', 'version', 'created_by', 'updated_by'
    ];

    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withDefault(); }
    public function updatedBy(): BelongsTo { return $this->belongsTo(User::class, 'updated_by')->withDefault(); }
    public function katalogData(): HasMany { return $this->hasMany(KatalogData::class, 'ogc_service_id'); }
}