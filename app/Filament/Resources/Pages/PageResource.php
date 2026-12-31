<?php

namespace App\Filament\Resources\Pages;

use App\Models\Page;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $modelLabel = 'sivu';

    protected static ?string $pluralModelLabel = 'sivut';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('title')->label('Otsikko')->required()->maxLength(255),
            Textarea::make('lead')->label('Ingressi')->rows(2),
            RichEditor::make('body')->label('Teksti')->toolbarButtons([
                ['bold', 'italic', 'underline', 'link'],
                ['h2', 'h3'],
                ['bulletList', 'orderedList', 'blockquote'],
                ['undo', 'redo'],
            ]),
            Toggle::make('published')->label('Julkaistu')->default(true),
            Section::make('Asetukset')->collapsed()->columns(2)->schema([
                TextInput::make('path')->label('Osoite')->required()->maxLength(255)
                    ->helperText('Esim. sukuseura/neuvosto. Etusivu on /')
                    ->unique(ignoreRecord: true)
                    ->regex('#^(/|[a-z0-9-]+(/[a-z0-9-]+)*)$#')
                    ->rule(fn () => function (string $attribute, mixed $value, Closure $fail) {
                        if (in_array(explode('/', (string) $value)[0], Page::RESERVED, true)) {
                            $fail('Tämä osoite on varattu.');
                        }
                    })
                    ->disabled(fn (?Page $record) => $record?->isHome() ?? false),
                TextInput::make('menu_label')->label('Nimi valikossa')->helperText('Tyhjä = ei valikossa'),
                Textarea::make('description')->label('Kuvaus hakukoneille')->maxLength(300)->rows(2)->columnSpanFull(),
                Select::make('lang')->label('Kieli')->options(['fi' => 'suomi', 'en' => 'englanti', 'sv' => 'ruotsi'])->default('fi')->required(),
                Select::make('template')->label('Sivun tyyppi')->options(['page' => 'Tekstisivu', 'products' => 'Tuotesivu'])->default('page')->required(),
                TextInput::make('sort')->label('Järjestys')->integer()->minValue(0)->default(0)->required(),
                Toggle::make('home_card')->label('Kortti etusivulla'),
                Toggle::make('footer_link')->label('Linkki sivun lopussa'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('title')->label('Otsikko')->searchable()->sortable(),
                TextColumn::make('path')->label('Osoite'),
                IconColumn::make('published')->label('Julkaistu')->boolean(),
                TextColumn::make('updated_at')->label('Muokattu')->dateTime('j.n.Y H:i')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function canDelete(Model $record): bool
    {
        return ! $record->isHome();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
