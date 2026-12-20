<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->filled('category')
            ? Category::active()->where('slug', (string) $request->query('category'))->first()
            : null;

        return $this->listing($request, $category);
    }

    public function category(Request $request, Category $category)
    {
        abort_unless($category->is_active, 404);

        return $this->listing($request, $category);
    }

    private function listing(Request $request, ?Category $category)
    {
        $q = trim((string) $request->query('q', ''));

        $posts = Post::published()
            ->with('category')
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->search($q)
            ->latestFirst()
            ->paginate(9)
            ->withQueryString();

        return view('blog.index', [
            'posts' => $posts,
            'category' => $category,
            'categories' => Category::active()->orderBy('sort_order')->get(),
            'q' => $q,
        ]);
    }

    public function tag(Tag $tag)
    {
        $posts = $tag->posts()->published()->with('category')->latestFirst()->paginate(9);

        return view('blog.index', [
            'posts' => $posts,
            'category' => null,
            'tag' => $tag,
            'categories' => Category::active()->orderBy('sort_order')->get(),
            'q' => '',
        ]);
    }

    public function show(Request $request, Post $post)
    {
        abort_unless($post->status === 'published' && $post->published_at?->isPast(), 404);

        $key = 'viewed.'.$post->id;
        if (! $request->session()->has($key) && ! $request->isMethod('HEAD')) {
            $post->increment('view_count');
            $request->session()->put($key, true);
        }

        $post->load(['category', 'author', 'tags', 'approvedComments']);
        [$body, $toc] = $post->renderedBody();

        return view('blog.show', [
            'post' => $post,
            'body' => $body,
            'toc' => $toc,
            'related' => $post->related(3),
        ]);
    }

    public function comment(Request $request, Post $post)
    {
        abort_unless($post->comments_enabled, 403);

        if ($request->filled('website')) { // honeypot
            return back();
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'body' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $approved = setting('comments_auto_approve', '0') === '1';

        Comment::create($data + [
            'post_id' => $post->id,
            'status' => $approved ? 'approved' : 'pending',
            'ip' => $request->ip(),
        ]);

        return redirect()->to(route('blog.show', $post).'#comments')->with(
            'comment_status',
            $approved ? 'Thanks! Your comment is live.' : 'Thanks! Your comment is awaiting moderation.'
        );
    }
}
