<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'comments_enabled' => 'boolean',
        'noindex' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if ($post->status === 'published' && ! $post->published_at) {
                $post->published_at = now();
            }
            $post->reading_time = max(1, (int) ceil(str_word_count(strip_tags((string) $post->body)) / 220));
            if (blank($post->excerpt)) {
                $post->excerpt = Str::limit(trim(strip_tags((string) $post->body)), 180);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('status', 'approved')->oldest();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->where('published_at', '<=', now());
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $like = '%'.addcslashes($term, '%_\\').'%';

        return $query->where(fn ($q) => $q->where('title', 'like', $like)
            ->orWhere('excerpt', 'like', $like)
            ->orWhere('body', 'like', $like));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function related(int $limit = 3)
    {
        $same = static::published()->with('category')
            ->where('id', '!=', $this->id)
            ->where('category_id', $this->category_id)
            ->latestFirst()->limit($limit)->get();

        if ($same->count() >= $limit) {
            return $same;
        }

        return $same->concat(
            static::published()->with('category')
                ->whereNotIn('id', $same->pluck('id')->push($this->id))
                ->orderByDesc('view_count')->limit($limit - $same->count())->get()
        );
    }

    /** Inject ids into h2/h3 headings and return [html, toc]. */
    public function renderedBody(): array
    {
        $toc = [];
        $used = [];
        $html = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/is', function ($m) use (&$toc, &$used) {
            $text = trim(strip_tags($m[3]));
            $id = Str::slug($text) ?: 'section';
            $base = $id;
            $n = 2;
            while (in_array($id, $used, true)) {
                $id = $base.'-'.$n++;
            }
            $used[] = $id;
            $toc[] = ['level' => (int) $m[1], 'id' => $id, 'text' => $text];

            return "<h{$m[1]} id=\"{$id}\"{$m[2]}>{$m[3]}</h{$m[1]}>";
        }, (string) $this->body);

        return [$html, $toc];
    }
}
