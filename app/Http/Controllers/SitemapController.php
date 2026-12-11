<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    /**
     * /sitemap.xml: static pages and published posts.
     * The admin, auth pages and the account page stay out.
     */
    public function __invoke(): Sitemap
    {
        $sitemap = Sitemap::create()
            ->add(Url::create(route('home'))->setPriority(1.0))
            ->add(Url::create(route('blog.index'))->setPriority(0.8))
            ->add(Url::create(route('privacy'))->setPriority(0.2))
            ->add(Url::create(route('terms'))->setPriority(0.2));

        Post::published()->get(['slug', 'updated_at'])->each(function (Post $post) use ($sitemap): void {
            $sitemap->add(
                Url::create(route('blog.show', $post->slug))
                    ->setLastModificationDate($post->updated_at)
                    ->setPriority(0.6)
            );
        });

        return $sitemap;
    }
}
