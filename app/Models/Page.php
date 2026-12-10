<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasSeo;

    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'status', 'meta_title', 'meta_description', 'canonical_url', 'is_indexable', 'schema_markup'];

    protected function casts(): array
    {
        return ['is_indexable' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function publicPath(?string $slug): string
    {
        return '/pages/'.$slug;
    }

    public function getUrlAttribute(): string
    {
        return route('pages.show', $this);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * URL of a published page by slug, or null so callers can fall back.
     */
    public static function urlFor(string $slug): ?string
    {
        // Cached on the current request only, so it never goes stale across requests or workers.
        $attributes = request()->attributes;
        $cache = $attributes->get('page_urls', []);
        if (! array_key_exists($slug, $cache)) {
            try {
                $cache[$slug] = static::published()->where('slug', $slug)->exists() ? route('pages.show', $slug) : null;
            } catch (\Throwable) {
                $cache[$slug] = null;
            }
            $attributes->set('page_urls', $cache);
        }

        return $cache[$slug];
    }

    protected function seoName(): string
    {
        return $this->title;
    }

    protected function seoFallbackDescription(): ?string
    {
        return $this->excerpt ?: $this->content;
    }
}
