<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KatalogData extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'katalog_data';

    protected $casts = [
        'tags' => 'array',
        'spatial_extent' => 'array',
        'temporal_extent' => 'array',
        'is_searchable' => 'boolean',
    ];

    public function metadata(): BelongsTo
    {
        return $this->belongsTo(Metadata::class, 'metadata_id');
    }

    public function ogcService(): BelongsTo
    {
        return $this->belongsTo(OgcService::class, 'ogc_service_id')->withDefault();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withDefault();
    }

    // --- RELASI KE KUGI (ASUMSI MODEL KUGI ADA) ---

    // Asumsi: Model KugiTema, KugiSubtema, KugiUnsur ada
    public function kugiTema(): BelongsTo
    {
        return $this->belongsTo(KugiTema::class, 'kugi_tema_id')->withDefault();
    }

    public function kugiSubtema(): BelongsTo
    {
        return $this->belongsTo(KugiSubtema::class, 'kugi_subtema_id')->withDefault();
    }

    public function kugiUnsur(): BelongsTo
    {
        return $this->belongsTo(KugiUnsur::class, 'kugi_unsur_id')->withDefault();
    }
}