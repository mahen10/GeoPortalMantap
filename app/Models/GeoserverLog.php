<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeoserverLog extends Model
{
    use HasFactory;
    protected $table = 'geoserver_logs';
    public $timestamps = false; // Hanya menggunakan created_at

    protected $fillable = [
        'data_spasial_id', 'operation', 'endpoint', 'request_payload', 
        'response_payload', 'http_status', 'user_id', 'created_at'
    ];

    protected $casts = [
        'http_status' => 'integer',
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id')->withDefault(); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id')->withDefault(); }
}