<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Mail\OrderPaidMail;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Marketplace';

    protected static ?int $navigationSort = 2;

    // ─── Form ─────────────────────────────────────────────────────────────────

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('order_number')->disabled(),
            Forms\Components\Select::make('buyer_id')
                ->relationship('buyer', 'name')
                ->disabled(),
            Forms\Components\TextInput::make('buyer_name')->disabled(),
            Forms\Components\TextInput::make('buyer_email')->disabled(),
            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'failed' => 'Failed',
                    'refunded' => 'Refunded',
                ]),
            Forms\Components\TextInput::make('total_amount')->disabled(),
            Forms\Components\TextInput::make('currency')->disabled(),
            Forms\Components\TextInput::make('payment_gateway')->disabled(),
            Forms\Components\TextInput::make('payment_method')->disabled(),
            Forms\Components\TextInput::make('gateway_payment_id')->disabled(),
            Forms\Components\Textarea::make('notes')->disabled()->columnSpanFull(),
            Forms\Components\DateTimePicker::make('paid_at')->disabled(),
        ]);
    }

    // ─── Table ────────────────────────────────────────────────────────────────

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('buyer.name')
                    ->searchable()
                    ->label('Buyer'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->sortable()
                    ->formatStateUsing(fn ($state, Order $record): string => $record->currency.' '.number_format((float) $state, 2)),

                Tables\Columns\TextColumn::make('payment_gateway')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'razorpay' ? 'info' : 'success'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        'refunded' => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime()
                    ->label('Paid At')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),

                Tables\Filters\SelectFilter::make('payment_gateway')
                    ->options([
                        'razorpay' => 'Razorpay',
                        'stripe' => 'Stripe',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('markPaid')
                    ->label('Mark Paid')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record): bool => $record->status === 'pending')
                    ->action(function (Order $record): void {
                        $record->markAsPaid('MANUAL-'.$record->order_number);
                        $recipient = $record->buyer_email ?? $record->buyer?->email;
                        if ($recipient) {
                            Mail::to($recipient)->send(new OrderPaidMail($record));
                        }
                    }),
                Tables\Actions\ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }
}
