<?php

/**
 * DatabaseSeeder
 * 
 * Este es el "Director de Orquesta" de los seeders. Es el archivo principal
 * que Laravel busca cuando ejecutamos el comando de seeding.
 */

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Método run(): Aquí definimos el ORDEN en que se deben ejecutar los seeders.
     */
    public function run(): void
    {
        /**
         * Es MUY IMPORTANTE el orden:
         * 1. Primero creamos las Categorías (porque el producto necesita un category_id).
         * 2. Luego creamos los Productos (que ya tienen categorías existentes para elegir).
         */
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
        
        // Aquí podríamos llamar a más seeders si tuviéramos (Usuarios, Roles, etc.)
    }
}
