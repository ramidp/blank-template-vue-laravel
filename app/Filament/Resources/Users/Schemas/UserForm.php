<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(User::class, 'email', ignoreRecord: true)
                    ->dehydrateStateUsing(fn (string $state): string => mb_strtolower(trim($state))),
                // Hashed by the model cast; required only on create, kept unchanged when left empty
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->rule(Password::min(8))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText(fn (string $operation): ?string => $operation === 'edit' ? 'Leave empty to keep the current password.' : null),
                Toggle::make('is_admin')
                    ->label('Can enter this panel')
                    ->default(false)
                    ->live()
                    // An admin cannot remove their own access by mistake
                    ->disabled(fn (?User $record): bool => $record?->is(auth()->user()) ?? false),
                Select::make('role')
                    ->label('Role')
                    ->options(User::ROLES)
                    ->default(User::ROLE_ADMIN)
                    ->required()
                    ->helperText('Editors manage content, blog, SEO per page and leads. Only admins see Settings, Users and Redirects.')
                    ->visible(fn (Get $get): bool => (bool) $get('is_admin'))
                    // An admin cannot downgrade their own role by mistake
                    ->disabled(fn (?User $record): bool => $record?->is(auth()->user()) ?? false),
            ]);
    }
}
