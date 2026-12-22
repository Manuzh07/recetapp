<?php

namespace Database\Seeders;

use App\Models\Ingrediente;
use Illuminate\Database\Seeder;

class IngredienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ingredientes = [
            'Harina de trigo',
            'Azúcar',
            'Sal',
            'Huevos',
            'Leche',
            'Mantequilla',
            'Aceite de oliva',
            'Queso crema',
            'Tomate',
            'Cebolla',
            'Ajo',
            'Pollo',
            'Arroz',
            'Pasta',
            'Levadura',
        ];

        foreach ($ingredientes as $nombre) {
            Ingrediente::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
