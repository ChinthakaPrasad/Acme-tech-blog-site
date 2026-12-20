<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public const COLORS = [
        'blue' => ['chip' => 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300', 'from' => '#2563eb', 'to' => '#22d3ee'],
        'violet' => ['chip' => 'bg-violet-100 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300', 'from' => '#7c3aed', 'to' => '#ec4899'],
        'emerald' => ['chip' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300', 'from' => '#059669', 'to' => '#22d3ee'],
        'amber' => ['chip' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300', 'from' => '#f59e0b', 'to' => '#ef4444'],
        'rose' => ['chip' => 'bg-rose-100 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300', 'from' => '#e11d48', 'to' => '#f97316'],
        'cyan' => ['chip' => 'bg-cyan-100 text-cyan-700 dark:bg-cyan-500/15 dark:text-cyan-300', 'from' => '#0891b2', 'to' => '#6366f1'],
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function theme(): array
    {
        return self::COLORS[$this->color] ?? self::COLORS['blue'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
