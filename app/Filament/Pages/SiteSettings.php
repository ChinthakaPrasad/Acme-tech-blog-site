<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 99;

    protected static ?string $title = 'Site settings';

    public ?array $data = [];

    private const BOOLS = ['comments_auto_approve'];

    private const KEYS = [
        'site_name', 'tagline', 'site_description', 'about',
        'contact_email', 'contact_phone', 'contact_address',
        'social_twitter', 'social_linkedin', 'social_github', 'social_facebook',
        'comments_auto_approve',
    ];

    public function mount(): void
    {
        $data = [];
        foreach (self::KEYS as $key) {
            $value = Setting::get($key);
            $data[$key] = in_array($key, self::BOOLS, true) ? $value === '1' : $value;
        }
        $this->form->fill($data);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Comments')
                    ->components([
                        Toggle::make('comments_auto_approve')->label('Auto-approve comments')->helperText('Off = you moderate each comment.'),
                    ]),
                Section::make('Brand & SEO')->columns(2)->components([
                    TextInput::make('site_name')->required(),
                    TextInput::make('tagline'),
                    Textarea::make('site_description')->label('Default meta description')->rows(2)->columnSpanFull()->maxLength(300),
                    Textarea::make('about')->label('About text (About page)')->rows(4)->columnSpanFull(),
                ]),
                Section::make('Contact details')->columns(3)->components([
                    TextInput::make('contact_email')->email(),
                    TextInput::make('contact_phone'),
                    TextInput::make('contact_address'),
                ]),
                Section::make('Social links')->columns(2)->components([
                    TextInput::make('social_twitter')->label('X / Twitter')->url(),
                    TextInput::make('social_linkedin')->label('LinkedIn')->url(),
                    TextInput::make('social_github')->label('GitHub')->url(),
                    TextInput::make('social_facebook')->label('Facebook')->url(),
                ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save changes')->submit('save')->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach (self::KEYS as $key) {
            $value = $state[$key] ?? null;
            Setting::put($key, in_array($key, self::BOOLS, true) ? ($value ? '1' : '0') : $value);
        }

        Notification::make()->title('Settings saved')->success()->send();
    }
}
