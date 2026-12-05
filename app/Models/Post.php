<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    /**
     * Editorial formats used across the desk.
     *
     * @var array<string, string>
     */
    public const KINDS = [
        'dispatch' => 'Dispatch',
        'teardown' => 'Teardown',
        'checklist' => 'Checklist',
        'essay' => 'Essay',
    ];

    /**
     * Core content pillars and their target editorial mix.
     *
     * @var array<string, string>
     */
    public const PILLARS = [
        'ai-news' => 'AI Intelligence',
        'ai-agents' => 'AI Agents & Engineering',
        'automation' => 'AI Automation & Workflows',
        'developer-tools' => 'AI Developer Tools',
        'research' => 'AI Experiments & Case Studies',
    ];

    /**
     * Top-level URL sections (5 pillars + cross-pillar tutorials).
     *
     * @var array<string, string>
     */
    public const SECTIONS = [
        'ai-news' => 'AI News',
        'ai-agents' => 'AI Agents',
        'automation' => 'Automation',
        'developer-tools' => 'Developer Tools',
        'tutorials' => 'Tutorials',
        'research' => 'Research',
    ];

    /**
     * Structured primary source types for attribution.
     *
     * @var array<string, string>
     */
    public const SOURCE_TYPES = [
        'official_blog' => 'Official Blog / Release',
        'docs' => 'Official Documentation',
        'paper' => 'Research Paper',
        'github_repo' => 'GitHub Repository',
        'benchmark' => 'Benchmark / Dataset',
    ];

    /**
     * Editorial verification checklist keys.
     *
     * @var array<string, string>
     */
    public const EDITORIAL_CHECKS = [
        'primary_source_verified' => 'Primary source verified',
        'claims_verified' => 'Claims & numbers verified',
        'fact_opinion_separated' => 'Fact vs. opinion clearly separated',
        'hands_on_tested' => 'Hands-on tested (if claimed)',
    ];

    protected $fillable = [
        'user_id',
        'listing_id',
        'title',
        'slug',
        'kicker',
        'kind',
        'pillar',
        'section',
        'cover_image',
        'cover_image_alt',
        'deck',
        'body',
        'tags',
        'sources',
        'editorial_checks',
        'attachments',
        'read_minutes',
        'is_featured',
        'status',
        'published_at',
        'last_reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'sources' => 'array',
            'editorial_checks' => 'array',
            'attachments' => 'array',
            'is_featured' => 'boolean',
            'read_minutes' => 'integer',
            'published_at' => 'datetime',
            'last_reviewed_at' => 'datetime',
        ];
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeOfKind(Builder $query, string $kind): Builder
    {
        return $query->where('kind', $kind);
    }

    public function scopeInSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section);
    }

    public function scopeInPillar(Builder $query, string $pillar): Builder
    {
        return $query->where('pillar', $pillar);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && ($this->published_at === null || $this->published_at->lte(now()));
    }

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? ucfirst($this->kind);
    }

    public function sectionSlug(): string
    {
        $candidate = $this->section ?: ($this->pillar ?: 'ai-news');

        return array_key_exists($candidate, self::SECTIONS) ? $candidate : 'ai-news';
    }

    public function sectionLabel(): string
    {
        return self::SECTIONS[$this->sectionSlug()] ?? 'AI News';
    }

    public function pillarLabel(): string
    {
        $pillar = $this->pillar ?: 'ai-news';

        return self::PILLARS[$pillar] ?? 'AI Intelligence';
    }

    public function url(): string
    {
        return route('articles.show', [
            'section' => $this->sectionSlug(),
            'post' => $this->slug,
        ]);
    }

    public function coverImageUrl(): string
    {
        if (filled($this->cover_image)) {
            if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
                return $this->cover_image;
            }

            return asset(ltrim($this->cover_image, '/'));
        }

        return route('og.post', $this);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
