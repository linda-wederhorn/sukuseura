<?php

namespace App\Filament\Resources\Users;

use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'käyttäjä';

    protected static ?string $pluralModelLabel = 'käyttäjät';

    protected static ?int $navigationSort = 4;

    private const ROLES = [User::ADMIN => 'Ylläpitäjä', User::EDITOR => 'Toimittaja'];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')->label('Nimi')->required()->maxLength(255),
            TextInput::make('email')->label('Sähköposti')->email()->required()->unique(ignoreRecord: true),
            // Nobody can demote themselves, so there is always an admin left.
            Select::make('role')->label('Rooli')->options(self::ROLES)->default(User::EDITOR)->required()
                ->disabled(fn (?User $record) => $record?->is(auth()->user()) ?? false),
            TextInput::make('password')->label('Salasana')->password()->rule(Password::min(12))
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state)),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nimi'),
                TextColumn::make('email')->label('Sähköposti'),
                TextColumn::make('role')->label('Rooli')->formatStateUsing(fn (string $state) => self::ROLES[$state] ?? $state),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function canDelete(Model $record): bool
    {
        return ! $record->is(auth()->user());
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
