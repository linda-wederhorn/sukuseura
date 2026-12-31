<?php

namespace App\Filament\Pages;

use App\Filament\Support\ImageUpload;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;

class SiteSettings extends Page
{
    protected static ?string $title = 'Sivuston asetukset';

    protected static ?string $navigationLabel = 'Asetukset';

    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(Setting::current()->only(['site_name', 'subtitle', 'crest', 'banner']));
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            TextInput::make('site_name')->label('Nimi')->required()->maxLength(60),
            TextInput::make('subtitle')->label('Alaotsikko')->maxLength(60),
            ImageUpload::make('crest', 'site')->label('Vaakuna')->acceptedFileTypes(['image/png', 'image/webp', 'image/svg+xml']),
            ImageUpload::make('banner', 'site')->label('Bannerikuva'),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Tallenna')->submit('save')])]),
        ]);
    }

    public function save(): void
    {
        $settings = Setting::current();
        $settings->fill($this->form->getState())->save();

        Notification::make()->title('Tallennettu')->success()->send();
    }
}
