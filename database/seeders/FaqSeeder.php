<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['question' => 'What is the first question customers usually ask?', 'answer' => 'A clear, direct answer in two or three sentences.'],
            ['question' => 'How long does it take?', 'answer' => 'Explain the typical timeline and what affects it.'],
            ['question' => 'How much does it cost?', 'answer' => 'Explain the pricing model or how a quote is prepared.'],
            ['question' => 'What happens after I get in touch?', 'answer' => 'Describe the next steps so the visitor knows what to expect.'],
        ];

        foreach ($rows as $index => $row) {
            Faq::create([...$row, 'sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}
