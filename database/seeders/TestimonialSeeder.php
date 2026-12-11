<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['quote' => 'A short, specific quote from a happy customer about the result they got.', 'author_name' => 'Customer Name', 'author_role' => 'Role, Company', 'rating' => 5],
            ['quote' => 'Another customer quote that answers a common objection in their own words.', 'author_name' => 'Second Customer', 'author_role' => 'Role, Company', 'rating' => 5],
            ['quote' => 'A third quote that mentions how fast or easy the process was.', 'author_name' => 'Third Customer', 'author_role' => 'Role, Company', 'rating' => 4],
        ];

        foreach ($rows as $index => $row) {
            Testimonial::create([...$row, 'sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}
