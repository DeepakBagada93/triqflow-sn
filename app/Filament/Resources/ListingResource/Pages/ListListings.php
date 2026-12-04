<?php

declare(strict_types=1);

namespace App\Filament\Resources\ListingResource\Pages;

use App\Filament\Resources\ListingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListListings extends ListRecords
{
    protected static string $resource = ListingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'pending_review' => Tab::make('Pending Review')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'pending_review')),
            'published' => Tab::make('Published')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'published')),
            'draft' => Tab::make('Draft')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'draft')),
        ];
    }
}
