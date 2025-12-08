<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KugiSubtema extends Model
{
    use HasFactory;
    protected $table = 'kugi_subtema';
    protected $fillable = ['kugi_tema_id', 'nama', 'kode'];

    public function tema(): BelongsTo { return $this->belongsTo(KugiTema::class, 'kugi_tema_id'); }
    public function unsurs(): HasMany { return $this->hasMany(KugiUnsur::class, 'kugi_subtema_id'); }
    public function dataSpasials(): HasMany { return $this->hasMany(DataSpasial::class, 'kugi_subtema_id'); }
}