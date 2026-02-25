<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Province extends Model
{
    use HasFactory;

    protected $table = 'provinces';

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Province memiliki banyak OPD
     */
    public function opds(): HasMany
    {
        return $this->hasMany(Opd::class);
    }

    /**
     * Province memiliki banyak user (melalui OPD)
     * Optional jika nanti ingin agregasi
     */
    public function users()
    {
        return $this->hasManyThrough(User::class, Opd::class);
    }

    /**
     * Province memiliki banyak data spasial (melalui OPD)
     * Optional untuk statistik global provinsi
     */
    public function dataSpasials()
    {
        return $this->hasManyThrough(DataSpasial::class, Opd::class);
    }
}
