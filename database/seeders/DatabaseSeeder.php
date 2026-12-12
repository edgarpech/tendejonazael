<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder principal de la base de datos.
 *
 * Ejecuta todos los seeders del sistema en orden de dependencia.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta los seeders principales: roles/permisos y usuarios.
     *
     * @return void
     */
    public function run(): void
    {
        // Permite repetir `migrate --seed` sin duplicar datos en una base ya instalada.
        if (\App\Models\Role::query()->exists()) {
            return;
        }

        $this->call([
            RolesAndPermissionsSeeder::class,
            UsersSeeder::class,
            ArticlesSeeder::class,
            ReviewsSeeder::class,
        ]);
    }
}