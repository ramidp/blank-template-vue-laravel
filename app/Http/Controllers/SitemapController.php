<?php

namespace App\Http\Controllers;

use App\Models\PageSeo;
use App\Models\Post;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    /**
     * /sitemap.xml: static pages and published posts.
     * The admin, auth pages, the account page and anything marked noindex stay out.
     */
    public function __invoke(): Sitemap
    {
        $noindexPaths = rescue(fn () => PageSeo::where('noindex', true)->pluck('path')->all(), [], false);

        $sitemap = Sitemap::create();

        $staticPages = [
            ['home', 1.0],
            ['blog.index', 0.8],
            ['privacy', 0.2],
            ['terms', 0.2],
        ];

        foreach ($staticPages as [$route, $priority]) {
            if (! in_array(PageSeo::normalizePath(route($route, absolute: false)), $noindexPaths, true)) {
                $sitemap->add(Url::create(route($route))->setPriority($priority));
            }
        }

        Post::published()
            ->where('noindex', false)
            ->whereNull('canonical_url')
            ->get(['slug', 'updated_at'])
            ->each(function (Post $post) use ($sitemap, $noindexPaths): void {
                if (in_array('/blog/'.$post->slug, $noindexPaths, true)) {
                    return;
                }

                $sitemap->add(
                    Url::create(route('blog.show', $post->slug))
                        ->setLastModificationDate($post->updated_at)
                        ->setPriority(0.6)
                );
            });

        return $sitemap;
    }
}
