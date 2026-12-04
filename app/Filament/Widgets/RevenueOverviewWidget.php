<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Listing;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RevenueOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Total paid orders
        $paidOrders = Order::where('status', 'paid');

        $totalINR = (clone $paidOrders)
            ->where('currency', 'INR')
            ->sum('total_amount');

        $totalUSD = (clone $paidOrders)
            ->where('currency', 'USD')
            ->sum('total_amount');

        $ordersToday = (clone $paidOrders)
            ->whereDate('paid_at', today())
            ->count();

        $pendingReview = Listing::where('status', 'pending_review')->count();

        $totalOrders = Order::where('status', 'paid')->count();

        return [
            Stat::make('Total Revenue (INR)', '₹'.number_format((float) $totalINR, 2))
                ->description('All-time Razorpay collections')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Total Revenue (USD)', '$'.number_format((float) $totalUSD, 2))
                ->description('All-time Stripe collections')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),

            Stat::make('Orders Today', (string) $ordersToday)
                ->description('Paid orders placed today')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('warning'),

            Stat::make('Total Paid Orders', (string) $totalOrders)
                ->description('All successful orders')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Pending Review', (string) $pendingReview)
                ->description('Listings awaiting approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingReview > 0 ? 'warning' : 'gray'),
        ];
    }
}
