<?php

namespace App\Filament\Resources\Comments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('post_id')->relationship('post', 'title')->disabled()->columnSpanFull(),
            TextInput::make('name')->required()->maxLength(80),
            TextInput::make('email')->email()->required()->maxLength(120),
            Textarea::make('body')->required()->rows(5)->columnSpanFull(),
            Select::make('status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'spam' => 'Spam'])->required()->native(false),
        ]);
    }
}
