<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Usuario::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test Usuario',
                'password' => 'password',
            ]
        );

        $this->call([
            CategoriaSeeder::class,
            IngredienteSeeder::class,
        ]);
    }
}
