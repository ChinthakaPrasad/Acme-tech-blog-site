<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->components([
                TextInput::make('name')->required()->maxLength(80)->live(onBlur: true)
                    ->afterStateUpdated(fn (Get $get, Set $set, ?string $state, string $operation) => $operation === 'create' || blank($get('slug'))
                        ? $set('slug', Str::slug((string) $state)) : null),
                TextInput::make('slug')->required()->maxLength(100)->unique(ignoreRecord: true),
                Select::make('color')->options(array_combine(array_keys(Category::COLORS), array_map('ucfirst', array_keys(Category::COLORS))))
                    ->default('blue')->required()->native(false),
                Toggle::make('is_active')->label('Visible on website')->default(true)->inline(false),
                Textarea::make('description')->rows(3)->columnSpanFull()->maxLength(500),
            ]),
            Section::make('SEO')->collapsed()->columns(1)->components([
                TextInput::make('meta_title')->maxLength(70),
                Textarea::make('meta_description')->rows(2)->maxLength(160),
            ]),
        ]);
    }
}
