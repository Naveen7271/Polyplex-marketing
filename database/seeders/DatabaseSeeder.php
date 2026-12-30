<?php

namespace Database\Seeders;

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
        $this->call([
            ProductSeeder::class,
            ProductDynamicSectionsSeeder::class,
            BrandSeeder::class,
            BlogSeeder::class,
            NewsEventSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
