<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class FeedController extends Controller
{
    public function sitemap()
    {
        $urls = [
            ['loc' => route('home'), 'lastmod' => now(), 'priority' => '1.0'],
            ['loc' => route('blog.index'), 'lastmod' => now(), 'priority' => '0.9'],
            ['loc' => route('about'), 'lastmod' => null, 'priority' => '0.5'],
        ];
        foreach (Category::active()->get() as $c) {
            $urls[] = ['loc' => route('category.show', $c), 'lastmod' => $c->updated_at, 'priority' => '0.7'];
        }
        foreach (Post::published()->where('noindex', false)->latestFirst()->get() as $p) {
            $urls[] = ['loc' => route('blog.show', $p), 'lastmod' => $p->updated_at, 'priority' => '0.8'];
        }

        return response()->view('feeds.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function rss()
    {
        $posts = Post::published()->with('category')->latestFirst()->limit(30)->get();

        return response()->view('feeds.rss', ['posts' => $posts])->header('Content-Type', 'application/rss+xml');
    }

    public function robots()
    {
        $txt = "User-agent: *\nDisallow: /admin\nDisallow: /blog?q=\nAllow: /\n\nSitemap: ".route('sitemap')."\n";

        return response($txt)->header('Content-Type', 'text/plain');
    }
}
