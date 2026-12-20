<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{
    public function __invoke()
    {
        $base = fn () => Post::published()->with('category');

        $featured = $base()->where('is_featured', true)->latestFirst()->limit(3)->get();
        if ($featured->count() < 3) {
            $featured = $featured->concat(
                $base()->whereNotIn('id', $featured->pluck('id'))->latestFirst()->limit(3 - $featured->count())->get()
            );
        }

        $trending = $base()->where('is_trending', true)->orderByDesc('view_count')->limit(5)->get();
        if ($trending->count() < 5) {
            $trending = $trending->concat(
                $base()->whereNotIn('id', $trending->pluck('id'))->orderByDesc('view_count')->limit(5 - $trending->count())->get()
            );
        }

        return view('home', [
            'featured' => $featured,
            'trending' => $trending,
            'latest' => $base()->latestFirst()->limit(6)->get(),
            'categories' => Category::active()->withCount(['posts' => fn ($q) => $q->published()])->orderBy('sort_order')->get(),
        ]);
    }
}
