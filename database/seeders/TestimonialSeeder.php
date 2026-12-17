<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Testimonial::defaultItems() as $item) {
            Testimonial::updateOrCreate(
                ['author' => $item['author']],
                $item
            );
        }
    }
}
