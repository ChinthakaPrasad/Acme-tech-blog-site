<?php

namespace App\Filament\Resources\Tags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(60)->live(onBlur: true)
                ->afterStateUpdated(fn (Get $get, Set $set, ?string $state, string $operation) => $operation === 'create' || blank($get('slug'))
                    ? $set('slug', Str::slug((string) $state)) : null),
            TextInput::make('slug')->required()->maxLength(80)->unique(ignoreRecord: true),
        ]);
    }
}
