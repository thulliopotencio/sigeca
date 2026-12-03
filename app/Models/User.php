<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_admin', 'ativo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'is_admin' => 'boolean',
            'ativo' => 'boolean',
        ];
    }

    public function modulos(): HasMany
    {
        return $this->hasMany(ModuloUsuario::class);
    }

    public function temModulo(string $modulo): bool
    {
        if (!($this->ativo ?? true)) {
            return false;
        }

        if ($this->is_admin ?? false) {
            return true;
        }

        if ($this->relationLoaded('modulos')) {
            return $this->modulos->contains('modulo', $modulo);
        }

        return $this->modulos()->where('modulo', $modulo)->exists();
    }
}
