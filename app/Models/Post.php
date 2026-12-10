<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasSeo;

    protected $fillable = [
        'author_id', 'title', 'slug', 'excerpt', 'content', 'cover_path', 'cover_alt', 'status', 'published_at',
        'meta_title', 'meta_description', 'canonical_url', 'is_indexable', 'schema_markup',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'is_indexable' => 'boolean'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function getCoverUrlAttribute(): ?string
    {
        return Media::url($this->cover_path);
    }

    public function getUrlAttribute(): string
    {
        return route('blog.show', $this);
    }

    public function publicPath(?string $slug): string
    {
        return '/blog/'.$slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 220));
    }

    protected function seoName(): string
    {
        return $this->title;
    }

    protected function seoFallbackDescription(): ?string
    {
        return $this->excerpt ?: $this->content;
    }

    public function schemaJson(): ?string
    {
        if (filled($this->schema_markup)) {
            return json_decode($this->schema_markup) !== null ? $this->schema_markup : null;
        }

        return json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->title,
            'description' => $this->seoDescription(),
            'image' => $this->cover_url,
            'datePublished' => optional($this->published_at ?? $this->created_at)->toAtomString(),
            'dateModified' => optional($this->updated_at)->toAtomString(),
            'author' => ['@type' => 'Organization', 'name' => config('wellsports.brand.name')],
            'mainEntityOfPage' => $this->seoCanonical(),
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
