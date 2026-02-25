<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Opd;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'opd_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function producedData(): HasMany
    {
        return $this->hasMany(DataSpasial::class, 'producer_id');
    }

    // Relasi: Pengguna bisa membuat banyak entri data spasial
    public function createdData(): HasMany
    {
        return $this->hasMany(DataSpasial::class, 'created_by');
    }

    
    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

        public function hasGlobalAccess(): bool
    {
        return $this->roles()
            ->where('is_global_access', true)
            ->exists();
    }
}
