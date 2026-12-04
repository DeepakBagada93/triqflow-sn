<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\SponsorResource\Pages;
use App\Models\Post;
use App\Models\Sponsor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SponsorResource extends Resource
{
    protected static ?string $model = Sponsor::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Editorial';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Sponsor intake')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('company_name')->required()->maxLength(120),
                    Forms\Components\TextInput::make('contact_name')->required()->maxLength(120),
                    Forms\Components\TextInput::make('contact_email')->email()->required()->maxLength(255),
                    Forms\Components\TextInput::make('product_url')->url()->maxLength(255),
                    Forms\Components\Select::make('tier')
                        ->options([
                            'issue_slot' => 'Issue slot',
                            'teardown' => 'Sponsored teardown',
                            'annual_partner' => 'Annual partner',
                        ])
                        ->required(),
                    Forms\Components\Select::make('status')
                        ->options([
                            'requested' => 'Requested',
                            'under_review' => 'Under review',
                            'scheduled' => 'Scheduled',
                            'published' => 'Published',
                            'declined' => 'Declined',
                        ])
                        ->required(),
                    Forms\Components\DatePicker::make('scheduled_for'),
                    Forms\Components\Select::make('post_id')
                        ->relationship('post', 'title')
                        ->searchable()
                        ->preload()
                        ->label('Linked teardown post'),
                    Forms\Components\Textarea::make('pitch')->rows(4)->columnSpanFull()->required(),
                    Forms\Components\Textarea::make('desk_notes')->rows(3)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('tier')->badge(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'scheduled' => 'info',
                        'under_review', 'requested' => 'warning',
                        'declined' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('scheduled_for')->date()->sortable(),
                Tables\Columns\TextColumn::make('contact_email')->searchable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'requested' => 'Requested',
                        'under_review' => 'Under review',
                        'scheduled' => 'Scheduled',
                        'published' => 'Published',
                        'declined' => 'Declined',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('draftTeardown')
                    ->label('Draft Teardown')
                    ->icon('heroicon-o-document-plus')
                    ->visible(fn (Sponsor $record): bool => $record->post_id === null)
                    ->action(function (Sponsor $record): void {
                        $post = Post::create([
                            'title' => $record->company_name.' — Sponsored Teardown',
                            'slug' => Str::slug($record->company_name.'-teardown-'.Str::random(4)),
                            'kind' => 'teardown',
                            'deck' => Str::limit($record->pitch, 180),
                            'body' => "Sponsored disclosure: Produced in partnership with {$record->company_name}.\n\n{$record->pitch}",
                            'author_id' => auth()->id(),
                        ]);

                        $record->update([
                            'post_id' => $post->id,
                            'status' => 'scheduled',
                        ]);
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSponsors::route('/'),
            'create' => Pages\CreateSponsor::route('/create'),
            'edit' => Pages\EditSponsor::route('/{record}/edit'),
        ];
    }
}
