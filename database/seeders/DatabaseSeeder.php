<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Main DatabaseSeeder - runs all seeders in correct order
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Run seeders in order (root accounts first, then dependent tables)
        $this->call([
            RootAccountSeeder::class,
            LinkedAccountSeeder::class,
            TodoSeeder::class,
        ]);
    }
}
