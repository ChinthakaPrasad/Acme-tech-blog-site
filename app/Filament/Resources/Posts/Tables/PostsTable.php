<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('cover_image')->disk('public')->width(80)->height(45)->label('Cover'),
                TextColumn::make('title')->searchable()->sortable()->limit(60)->weight('medium')
                    ->description(fn (Post $r) => '/blog/'.$r->slug),
                TextColumn::make('category.name')->badge()->sortable(),
                TextColumn::make('status')->badge()
                    ->state(fn (Post $r) => $r->status === 'published' && $r->published_at?->isFuture() ? 'scheduled' : $r->status)
                    ->color(fn (string $state) => match ($state) {
                        'published' => 'success', 'scheduled' => 'info', default => 'gray',
                    }),
                ToggleColumn::make('is_featured')->label('Featured'),
                ToggleColumn::make('is_trending')->label('Trending'),
                TextColumn::make('view_count')->label('Views')->numeric()->sortable(),
                TextColumn::make('published_at')->label('Published')->dateTime('M j, Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')->relationship('category', 'name'),
                SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published']),
                TernaryFilter::make('is_featured')->label('Featured'),
                TernaryFilter::make('is_trending')->label('Trending'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Post $r) => route('blog.show', $r))
                    ->openUrlInNewTab()
                    ->visible(fn (Post $r) => $r->status === 'published'),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
