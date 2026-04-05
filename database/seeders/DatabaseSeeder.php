<?php

// Angeliani Junitaviana Herman
// 245150700111021

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MovieSeeder::class,
        ]);
    }
}