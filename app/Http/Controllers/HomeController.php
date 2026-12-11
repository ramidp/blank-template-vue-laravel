<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * One-page landing: every section's database content in one request.
     */
    public function __invoke(): Response
    {
        return Inertia::render('Home', [
            'services' => Service::visible()->with('image')->get()->map->toCard(),
            'testimonials' => Testimonial::visible()->with('avatar')->get()->map->toCard(),
            'faqs' => Faq::visible()->get()->map->toCard(),
            'team' => TeamMember::visible()->with('photo')->get()->map->toCard(),
            'latestPosts' => Post::published()->with('cover')->limit(3)->get()->map->toCard(),
        ]);
    }
}
