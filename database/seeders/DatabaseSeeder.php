<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        fake()->seed(2106);

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
