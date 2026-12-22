<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'titulo',
    'descripcion',
    'duracion',
    'dificultad',
    'imagen',
    'es_publica',
    'raciones',
    'categoria_id'
])]
class Receta extends Model
{
    protected $table = 'recetas';

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function valoraciones(): HasMany
    {
        return $this->hasMany(Valoracion::class);
    }

    public function pasos(): HasMany
    {
        return $this->hasMany(Paso::class)->orderBy('numero_paso');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }

    public function ingredientes(): BelongsToMany
    {
        return $this->belongsToMany(Ingrediente::class)
            ->withPivot('cantidad', 'unidad');
    }

    public function colecciones(): BelongsToMany
    {
        return $this->belongsToMany(Coleccion::class);
    }

    public function usuariosFavoritos(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'favoritos');
    }
}