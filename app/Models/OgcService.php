<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OgcService extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ogc_services';

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withDefault();
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withDefault();
    }

    // Relasi: Satu OGC Service bisa digunakan di banyak Katalog Data
    public function katalogData(): HasMany
    {
        return $this->hasMany(KatalogData::class, 'ogc_service_id');
    }
}