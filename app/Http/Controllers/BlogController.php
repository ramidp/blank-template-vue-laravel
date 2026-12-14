<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    /**
     * Paginated list of published posts (9 per page).
     */
    public function index(): Response
    {
        $posts = Post::published()
            ->with('cover')
            ->paginate(9)
            ->withQueryString()
            ->through(fn (Post $post): array => $post->toCard());

        return Inertia::render('blog/Index', [
            'posts' => $posts,
        ]);
    }

    /**
     * A single published post; drafts and future posts return 404.
     */
    public function show(Post $post): Response
    {
        $isVisible = $post->is_published && $post->published_at && $post->published_at->lte(now());

        abort_unless($isVisible, 404);

        $post->load('cover');

        return Inertia::render('blog/Show', [
            'post' => [
                ...$post->toCard(),
                'body' => $this->lazyImages((string) $post->body),
                'meta_title' => $post->meta_title,
                'meta_description' => $post->meta_description,
                'canonical_url' => $post->canonical_url,
                'noindex' => $post->noindex,
                'published_iso' => $post->published_at->toIso8601String(),
                'updated_iso' => $post->updated_at?->toIso8601String(),
            ],
            'related' => Post::published()
                ->with('cover')
                ->whereKeyNot($post->getKey())
                ->limit(3)
                ->get()
                ->map->toCard(),
        ]);
    }

    /**
     * Images inside the post body load lazily (they are never the LCP: the cover is).
     */
    private function lazyImages(string $html): string
    {
        return (string) preg_replace('/<img(?![^>]*\bloading=)/i', '<img loading="lazy" decoding="async"', $html);
    }
}
