<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopPosts extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Most viewed articles';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Post::query()->with('category')->orderByDesc('view_count'))
            ->paginated([5])
            ->columns([
                TextColumn::make('title')->limit(70)->weight('medium'),
                TextColumn::make('category.name')->badge(),
                TextColumn::make('view_count')->label('Views')->numeric(),
                TextColumn::make('published_at')->label('Published')->dateTime('M j, Y'),
            ]);
    }
}
