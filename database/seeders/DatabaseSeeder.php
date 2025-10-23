<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamamos a todos los seeders que queramos ejecutar
        $this->call([
            CategoriaSeeder::class,
            // Aquí puedes agregar otros seeders más adelante
            // Ejemplo: InstitucionSeeder::class,
        ]);

        echo "🌱 Base de datos sembrada correctamente.\n";
    }
}
