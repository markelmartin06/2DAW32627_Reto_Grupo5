<?php

namespace Database\Seeders;

use App\Models\Perfil;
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
        // Perfil::factory(10)->create();

        Perfil::factory()->create([
            'nombre_usuario' => 'prueba',
            'email' => 'test@example.com',
        ]);
    }
}
