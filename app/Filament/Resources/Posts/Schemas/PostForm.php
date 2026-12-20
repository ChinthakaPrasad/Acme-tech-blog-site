<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)->columnSpan(2)->components([
                    Section::make('Article')->components([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(180)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation) {
                                if ($operation === 'create' || blank($get('slug'))) {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(200)
                            ->unique(ignoreRecord: true)
                            ->helperText('The URL of the article: /blog/your-slug'),
                        Textarea::make('excerpt')
                            ->rows(3)
                            ->maxLength(400)
                            ->helperText('Short summary shown on cards and in Google. Leave empty to auto-generate.'),
                        RichEditor::make('body')
                            ->required()
                            ->columnSpanFull()
                            ->extraInputAttributes(['style' => 'min-height: 28rem;'])
                            ->toolbarButtons([
                                ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                                ['h2', 'h3', 'blockquote', 'codeBlock', 'code'],
                                ['alignStart', 'alignCenter', 'alignEnd'],
                                ['bulletList', 'orderedList', 'horizontalRule'],
                                ['attachFiles', 'table'],
                                ['undo', 'redo'],
                            ])
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('posts/content')
                            ->fileAttachmentsVisibility('public'),
                    ]),
                    Section::make('SEO')
                        ->description('Optional — defaults are generated from the title and excerpt.')
                        ->collapsed()
                        ->components([
                            TextInput::make('meta_title')->maxLength(70)->helperText('Ideal: under 60 characters.'),
                            Textarea::make('meta_description')->rows(2)->maxLength(160)->helperText('Ideal: 120–160 characters.'),
                            TextInput::make('canonical_url')->url()->maxLength(255),
                            Toggle::make('noindex')->label('Hide from search engines (noindex)'),
                        ]),
                ]),

                Grid::make(1)->columnSpan(1)->components([
                    Section::make('Publish')->components([
                        Select::make('status')
                            ->options(['draft' => 'Draft', 'published' => 'Published'])
                            ->default('draft')
                            ->required()
                            ->native(false)
                            ->live(),
                        DateTimePicker::make('published_at')
                            ->label('Publish date')
                            ->seconds(false)
                            ->helperText('Set a future date to schedule the article. Empty = publish now.')
                            ->visible(fn (Get $get) => $get('status') === 'published'),
                        Toggle::make('is_featured')->label('Featured')->helperText('Shown in the Featured section on the home page.'),
                        Toggle::make('is_trending')->label('Trending')->helperText('Pinned to Trending now.'),
                        Toggle::make('comments_enabled')->label('Allow comments')->default(true),
                    ]),
                    Section::make('Organise')->components([
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')->required()->maxLength(80),
                                TextInput::make('slug')->required()->maxLength(100)->unique('categories', 'slug'),
                            ]),
                        Select::make('tags')
                            ->relationship('tags', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')->required()->maxLength(60),
                                TextInput::make('slug')->required()->maxLength(80)->unique('tags', 'slug'),
                            ]),
                    ]),
                    Section::make('Cover image')->components([
                        FileUpload::make('cover_image')
                            ->image()
                            ->imageEditor()
                            ->imageAspectRatio('16:9')
                            ->automaticallyCropImagesToAspectRatio()
                            ->automaticallyResizeImagesToWidth(1600)
                            ->disk('public')
                            ->directory('posts/covers')
                            ->visibility('public')
                            ->maxSize(4096),
                        TextInput::make('cover_alt')->label('Image description (alt text)')->maxLength(160),
                    ]),
                    Hidden::make('user_id')->default(fn () => auth()->id()),
                ]),
            ]);
    }
}
