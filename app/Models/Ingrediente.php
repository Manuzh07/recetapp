<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'nombre',
])]
class Ingrediente extends Model
{
    protected $table = 'ingredientes';

    public function recetas(): BelongsToMany
    {
        return $this->belongsToMany(Receta::class)
            ->withPivot('cantidad', 'unidad');
    }
}