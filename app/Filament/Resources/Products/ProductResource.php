<?php

namespace App\Filament\Resources\Products;

use App\Filament\Support\ImageUpload;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $modelLabel = 'tuote';

    protected static ?string $pluralModelLabel = 'tuotteet';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')->label('Nimi')->required()->maxLength(255),
            TextInput::make('price')->label('Hinta (€)')->numeric()->minValue(0)->maxValue(999999),
            ImageUpload::make('image', 'products')->label('Kuva'),
            Textarea::make('description')->label('Kuvaus')->rows(3),
            TextInput::make('sort')->label('Järjestys')->integer()->minValue(0)->default(0)->required(),
            Toggle::make('published')->label('Julkaistu')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('name')->label('Nimi')->searchable(),
                TextColumn::make('price')->label('Hinta')->money('EUR'),
                IconColumn::make('published')->label('Julkaistu')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
