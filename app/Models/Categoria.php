<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nombre',
])]
class Categoria extends Model
{
    protected $table = 'categorias';

    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class);
    }
}