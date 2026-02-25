<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataUsageLog extends Model
{
    use HasFactory;
    protected $table = 'data_usage_logs';
    public $timestamps = false; // Hanya menggunakan created_at

    protected $fillable = [
        'data_spasial_id', 'user_id', 'action', 'ip_address', 
        'user_agent', 'notes', 'created_at','opd_id',
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id')->withDefault(); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id')->withDefault(); }
    public function opd(): BelongsTo
{
    return $this->belongsTo(Opd::class);
}

    }