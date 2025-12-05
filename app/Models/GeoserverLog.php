<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeoserverLog extends Model
{
    use HasFactory;

    // Tambahkan properti $fillable ini
    protected $fillable = [
        'data_spasial_id', // Wajib, sesuai error log
        'action',          // Kolom lain yang Anda simpan (misal: UPLOAD, PUBLISH, SUCCESS, ERROR)
        'message',         // Kolom lain (detail log/pesan error)
        'type',            // Kolom lain (misal: INFO, WARNING, CRITICAL)
    ];

    protected $table = 'geoserver_logs';
    public $timestamps = false; // Karena created_at di-handle manual

    public function dataSpasial(): BelongsTo
    {
        return $this->belongsTo(DataSpasial::class, 'data_spasial_id')->withDefault();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault();
    }
}