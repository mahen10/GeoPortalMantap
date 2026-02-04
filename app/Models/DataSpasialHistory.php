<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataSpasialHistory extends Model
{
    use HasFactory;
    
    protected $table = 'data_spasial_history';
    public $timestamps = false; // Karena hanya menggunakan created_at

    protected $fillable = [
        'data_spasial_id', 'action', 'user_id',
        'previous_status_verifikasi', 'new_status_verifikasi',
        'previous_status_validasi', 'new_status_validasi',
        'previous_status_publish', 'new_status_publish',
        'note', 'created_at'
    ];
    
    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id')->withDefault(); }
}