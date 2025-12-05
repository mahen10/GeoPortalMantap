<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataSpasial extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'data_spasials';
    protected $primaryKey = 'id';


    // >>>>>> PENAMBAHAN FILLABLE WAJIB UNTUK UPDATE <<<<<<
    protected $fillable = [
        // Identitas dasar
        'uuid',
        'title',
        'description',
        'producer_id',
        'type',
        'spatial_format',
        'storage_path',
        'file_size',
        'geom_type',
        'srs',
        'bbox',
        'temporal_extent',

        // Status workflow
        'is_published',
        'status_verifikasi',
        'status_validasi',
        'status_publish',

        // Integrasi ke GeoServer (INI KRITIS)
        'workspace',
        'datastore',
        'layer_name',
        'published_at',
        
        // Relasi user
        'created_by',
        'updated_by',
    ];
    // >>>>>> AKHIR PENAMBAHAN FILLABLE <<<<<<

    // Kolom yang harus di-cast ke tipe data tertentu
    protected $casts = [
        'bbox' => 'array',
        'temporal_extent' => 'array',
        'is_published' => 'boolean',
        // Jika ada kolom lain yang menggunakan cast, tambahkan di sini.
    ];
    
    // --- RELASI KE USER ---

    public function producer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'producer_id')->withDefault();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withDefault();
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withDefault();
    }

    // --- RELASI KE KOMPONEN UTAMA ---

    public function files(): HasMany
    {
        return $this->hasMany(SpatialFile::class, 'data_spasial_id');
    }

    public function metadata(): HasOne
    {
        return $this->hasOne(Metadata::class, 'data_spasial_id');
    }

    public function geoserverLayers(): HasMany
    {
        return $this->hasMany(GeoserverLayer::class, 'data_spasial_id');
    }

    // --- RELASI KE RIWAYAT & VERSI ---

    public function history(): HasMany
    {
        return $this->hasMany(DataSpasialHistory::class, 'data_spasial_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DataVersion::class, 'data_spasial_id');
    }

    // --- RELASI KE PROPERTI SPESIFIK TIPE DATA ---

    public function rasterProperties(): HasOne
    {
        return $this->hasOne(RasterProperty::class, 'data_spasial_id');
    }

    public function tileProperties(): HasOne
    {
        return $this->hasOne(TileProperty::class, 'data_spasial_id');
    }

    public function lidarProperties(): HasOne
    {
        return $this->hasOne(LidarProperty::class, 'data_spasial_id');
    }

    public function satelliteBands(): HasMany
    {
        return $this->hasMany(SatelliteBand::class, 'data_spasial_id');
    }

    // --- RELASI KE LOGS & STATISTIK ---

    public function geoserverLogs(): HasMany
    {
        return $this->hasMany(GeoserverLog::class, 'data_spasial_id');
    }

    public function layerStats(): HasOne
    {
        return $this->hasOne(LayerStat::class, 'data_spasial_id');
    }

    public function usageLogs(): HasMany
    {
        return $this->hasMany(DataUsageLog::class, 'data_spasial_id');
    }
}