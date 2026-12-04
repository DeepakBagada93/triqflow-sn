<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'listing_id',
        'price_paid',
        'license_key',
        'download_count',
        'max_downloads',
    ];

    protected function casts(): array
    {
        return [
            'price_paid' => 'decimal:2',
            'download_count' => 'integer',
            'max_downloads' => 'integer',
        ];
    }

    // ─── Boot ─────────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (OrderItem $item): void {
            if (empty($item->license_key)) {
                $item->license_key = (string) Str::uuid();
            }
        });
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function canDownload(): bool
    {
        return $this->download_count < $this->max_downloads;
    }

    public function incrementDownload(): void
    {
        $this->increment('download_count');
    }
}
