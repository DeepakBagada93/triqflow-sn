<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Editorial';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('The piece')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Forms\Components\Textarea::make('deck')
                        ->label('Standfirst / deck')
                        ->rows(3)
                        ->maxLength(400)
                        ->helperText('One or two sentences shown under the headline and in the desk index.'),

                    Forms\Components\TextInput::make('kicker')
                        ->maxLength(60)
                        ->placeholder('FIELD NOTES'),

                    Forms\Components\Select::make('pillar')
                        ->label('Content pillar')
                        ->options(Post::PILLARS)
                        ->required()
                        ->default('ai-news')
                        ->live()
                        ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set, ?string $state): void {
                            if ($get('section') !== 'tutorials' && filled($state)) {
                                $set('section', $state);
                            }
                        }),

                    Forms\Components\Select::make('section')
                        ->label('URL section')
                        ->options(Post::SECTIONS)
                        ->required()
                        ->default('ai-news')
                        ->helperText('Determines the permanent /{section}/{slug}/ URL.'),

                    Forms\Components\Select::make('kind')
                        ->options(Post::KINDS)
                        ->required()
                        ->default('dispatch'),

                    Forms\Components\TextInput::make('cover_image')
                        ->label('Thumbnail / Cover Image Path or URL')
                        ->placeholder('images/posts/what-is-harness-engineering.png')
                        ->maxLength(500),

                    Forms\Components\TextInput::make('cover_image_alt')
                        ->label('Thumbnail Alt Text (SEO & Accessibility)')
                        ->placeholder('Diagram showing typed AI agent execution harness and schema validation')
                        ->maxLength(255),

                    Forms\Components\MarkdownEditor::make('body')
                        ->required()
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Sources & editorial guardrails')
                ->schema([
                    Forms\Components\Repeater::make('sources')
                        ->label('Primary sources')
                        ->schema([
                            Forms\Components\TextInput::make('label')
                                ->required()
                                ->maxLength(160),
                            Forms\Components\TextInput::make('url')
                                ->required()
                                ->url()
                                ->maxLength(500),
                            Forms\Components\Select::make('type')
                                ->options(Post::SOURCE_TYPES)
                                ->required()
                                ->default('official_blog'),
                        ])
                        ->columns(3)
                        ->columnSpanFull()
                        ->helperText('Cite official blogs, docs, papers, GitHub repos, or benchmarks.'),

                    Forms\Components\CheckboxList::make('editorial_checks')
                        ->label('Editorial checklist')
                        ->options(Post::EDITORIAL_CHECKS)
                        ->columns(2)
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('attachments')
                        ->label('Downloadable resources & templates')
                        ->schema([
                            Forms\Components\TextInput::make('label')
                                ->required()
                                ->placeholder('n8n Lead Enrichment Workflow JSON'),
                            Forms\Components\TextInput::make('format')
                                ->placeholder('n8n JSON'),
                            Forms\Components\TextInput::make('url')
                                ->required()
                                ->url()
                                ->placeholder('https://github.com/triqflow/...'),
                        ])
                        ->columns(3)
                        ->collapsed()
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Placement')
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->relationship('author', 'name')
                        ->label('Author')
                        ->required(),

                    Forms\Components\Select::make('listing_id')
                        ->relationship('listing', 'title')
                        ->label('Linked listing')
                        ->searchable()
                        ->preload(),

                    Forms\Components\TagsInput::make('tags')
                        ->placeholder('n8n, production'),

                    Forms\Components\TextInput::make('read_minutes')
                        ->numeric()
                        ->default(5)
                        ->minValue(1),

                    Forms\Components\DateTimePicker::make('published_at')
                        ->default(now()),

                    Forms\Components\DateTimePicker::make('last_reviewed_at')
                        ->label('Last reviewed at'),

                    Forms\Components\Toggle::make('is_featured')
                        ->label('Lead the desk'),

                    Forms\Components\Select::make('status')
                        ->options([
                            'draft' => 'Draft',
                            'pending_review' => 'Pending review',
                            'published' => 'Published',
                            'archived' => 'Archived',
                        ])
                        ->required()
                        ->default('draft'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->limit(60)
                    ->description(fn (Post $record): string => $record->sectionLabel().' · '.$record->kindLabel()),

                Tables\Columns\TextColumn::make('pillar')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Post::PILLARS[$state ?? 'ai-news'] ?? 'AI Intelligence')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('author.name')
                    ->label('Author')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('read_minutes')
                    ->label('Min')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Lead')
                    ->boolean(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'pending_review' => 'warning',
                        'archived' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('published_at')
                    ->dateTime('M j, Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('section')
                    ->options(Post::SECTIONS),

                Tables\Filters\SelectFilter::make('pillar')
                    ->options(Post::PILLARS),

                Tables\Filters\SelectFilter::make('kind')
                    ->options(Post::KINDS),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'pending_review' => 'Pending review',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->url(fn (Post $record): string => $record->url())
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-arrow-top-right-on-square'),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
