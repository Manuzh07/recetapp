<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'numero_paso',
    'contenido',
    'receta_id',
])]
class Paso extends Model
{
    protected $table = 'pasos';

    public function receta(): BelongsTo
    {
        return $this->belongsTo(Receta::class);
    }
}