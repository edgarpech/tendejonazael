<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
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