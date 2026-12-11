<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $titles = [
            'First sample post title',
            'Second sample post title',
            'Third sample post title',
        ];

        foreach ($titles as $index => $title) {
            Post::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => 'A one or two sentence summary of the post, shown on the blog list and on the home page.',
                'body' => '<p>Opening paragraph of the post.</p><h2>A section heading</h2><p>Body text written in the admin with the rich text editor.</p><ul><li>First point</li><li>Second point</li></ul>',
                'is_published' => true,
                'published_at' => now()->subDays(($index + 1) * 7),
            ]);
        }
    }
}
