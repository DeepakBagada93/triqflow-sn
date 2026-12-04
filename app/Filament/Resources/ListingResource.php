<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\ListingResource\Pages;
use App\Models\Listing;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ListingResource extends Resource
{
    protected static ?string $model = Listing::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Marketplace';

    protected static ?int $navigationSort = 1;

    // ─── Form ─────────────────────────────────────────────────────────────────

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Listing Details')->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable(),

                Forms\Components\Select::make('listing_type')
                    ->options([
                        'paid_product' => 'Paid Product',
                        'free_directory' => 'Free Directory',
                        'freemium' => 'Freemium',
                    ])
                    ->required(),

                Forms\Components\Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'pending_review' => 'Pending Review',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('editorial_kicker')
                    ->placeholder('VERIFIED WORKFLOW, EDITOR\'S PICK…')
                    ->maxLength(100),

                Forms\Components\TextInput::make('tagline')->maxLength(255),

                Forms\Components\MarkdownEditor::make('description')->columnSpanFull(),
                Forms\Components\MarkdownEditor::make('setup_guide')->columnSpanFull(),
                Forms\Components\Textarea::make('editor_notes')
                    ->label('Who should not buy this (Editor notes)')
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('cost_per_run')
                    ->label('Cost per run')
                    ->placeholder('e.g. ~$0.02 / lead'),
                Forms\Components\TextInput::make('monthly_cost')
                    ->label('Estimated monthly cost')
                    ->placeholder('e.g. $12–20 / mo'),
            ])->columns(2),

            Forms\Components\Section::make('Pricing & File')->schema([
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->prefix('₹')
                    ->default(0),

                Forms\Components\TextInput::make('compare_at_price')
                    ->numeric()
                    ->prefix('₹')
                    ->nullable(),

                Forms\Components\Select::make('currency')
                    ->options(['INR' => 'INR (₹)', 'USD' => 'USD ($)'])
                    ->default('INR'),

                Forms\Components\TextInput::make('file_path')
                    ->label('Private File Path')
                    ->placeholder('listings/filename.zip')
                    ->maxLength(500),

                Forms\Components\TextInput::make('file_size_kb')
                    ->numeric()
                    ->label('File Size (KB)'),

                Forms\Components\TextInput::make('demo_video_url')
                    ->url()
                    ->maxLength(500),
            ])->columns(2),

            Forms\Components\Section::make('Tech Stack & Meta')->schema([
                Forms\Components\TagsInput::make('tech_stack')
                    ->placeholder('n8n, Groq, MCP, Supabase…')
                    ->suggestions(['n8n', 'Make', 'Groq', 'OpenAI', 'Supabase', 'MCP', 'Claude', 'Cursor']),

                Forms\Components\TextInput::make('compatibility_version')
                    ->placeholder('n8n v1.70+ / Claude Code'),

                Forms\Components\Toggle::make('is_featured')->label('Featured Listing'),

                Forms\Components\DateTimePicker::make('featured_until')
                    ->label('Featured Until (optional)'),
            ])->columns(2),
        ]);
    }

    // ─── Table ────────────────────────────────────────────────────────────────

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category.name')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('listing_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid_product' => 'success',
                        'free_directory' => 'info',
                        'freemium' => 'warning',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'pending_review' => 'warning',
                        'draft' => 'gray',
                        'archived' => 'danger',
                    }),

                Tables\Columns\TextColumn::make('price')
                    ->money('INR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('upvotes_count')
                    ->label('Upvotes')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Creator')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'pending_review' => 'Pending Review',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),

                Tables\Filters\SelectFilter::make('listing_type')
                    ->options([
                        'paid_product' => 'Paid Product',
                        'free_directory' => 'Free Directory',
                        'freemium' => 'Freemium',
                    ]),

                Tables\Filters\Filter::make('pending_review')
                    ->query(fn (Builder $query) => $query->where('status', 'pending_review'))
                    ->label('Pending Approval'),

                Tables\Filters\Filter::make('is_featured')
                    ->query(fn (Builder $query) => $query->where('is_featured', true))
                    ->label('Featured Only'),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Listing $record): bool => $record->status === 'pending_review')
                    ->action(fn (Listing $record) => $record->update(['status' => 'published'])),

                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Listing $record): bool => $record->status === 'pending_review')
                    ->action(fn (Listing $record) => $record->update(['status' => 'archived'])),

                Tables\Actions\Action::make('toggle_featured')
                    ->label(fn (Listing $record): string => $record->is_featured ? 'Unfeature' : 'Feature')
                    ->icon('heroicon-o-star')
                    ->color('warning')
                    ->action(fn (Listing $record) => $record->update(['is_featured' => ! $record->is_featured])),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('approve_selected')
                    ->label('Approve Selected')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(fn (Collection $records) => $records->each->update(['status' => 'published'])),

                Tables\Actions\BulkAction::make('archive_selected')
                    ->label('Archive Selected')
                    ->color('danger')
                    ->action(fn (Collection $records) => $records->each->update(['status' => 'archived'])),

                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    // ─── Pages ────────────────────────────────────────────────────────────────

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListListings::route('/'),
            'create' => Pages\CreateListing::route('/create'),
            'edit' => Pages\EditListing::route('/{record}/edit'),
        ];
    }
}
