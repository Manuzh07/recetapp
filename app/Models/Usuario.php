<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'foto', 'biografia'])]
#[Hidden(['password', 'remember_token'])]
class Usuario extends Authenticatable
{
    /** @use HasFactory<UsuarioFactory> */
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
        ];
    }
    protected $table = 'usuarios';
    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class);
    }
    public function valoraciones(): HasMany
    {
        return $this->hasMany(Valoracion::class);
    }
        public function colecciones(): HasMany
    {
        return $this->hasMany(Coleccion::class);
    }

    public function favoritos(): BelongsToMany
    {
        return $this->belongsToMany(Receta::class, 'favoritos');
    }
    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }
}
