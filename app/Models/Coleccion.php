<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'nombre',
    'descripcion',
    'usuario_id',
])]
class Coleccion extends Model
{
    protected $table = 'colecciones';

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function recetas(): BelongsToMany
    {
        return $this->belongsToMany(Receta::class);
    }
}