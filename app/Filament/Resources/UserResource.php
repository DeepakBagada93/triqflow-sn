<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Configuration';

    protected static ?int $navigationSort = 11;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(255),
            Forms\Components\TextInput::make('slug')->maxLength(255)->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('email')->email()->required()->maxLength(255),

            Forms\Components\Select::make('role')
                ->options([
                    'admin' => 'Admin',
                    'creator' => 'Creator',
                    'buyer' => 'Buyer',
                ])
                ->required(),

            Forms\Components\TextInput::make('editorial_role')
                ->label('Editorial title / role')
                ->placeholder('Founder & Editor-in-Chief')
                ->maxLength(120),
            Forms\Components\TextInput::make('avatar_url')->url()->maxLength(500),
            Forms\Components\Textarea::make('bio')->rows(3),
            Forms\Components\TextInput::make('website_url')->url()->maxLength(500),
            Forms\Components\TextInput::make('github_url')->url()->maxLength(500),
            Forms\Components\TextInput::make('x_url')->url()->maxLength(500),

            Forms\Components\KeyValue::make('payout_details')
                ->label('Payout Details (JSON)')
                ->keyLabel('Field')
                ->valueLabel('Value'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'creator' => 'warning',
                        'buyer' => 'info',
                    }),
                Tables\Columns\TextColumn::make('orders_count')
                    ->counts('orders')
                    ->label('Orders'),
                Tables\Columns\TextColumn::make('listings_count')
                    ->counts('listings')
                    ->label('Listings'),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'admin' => 'Admin',
                        'creator' => 'Creator',
                        'buyer' => 'Buyer',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
