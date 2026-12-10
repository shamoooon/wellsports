<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasSeo;

    protected $fillable = [
        'name', 'slug', 'tag', 'description', 'image_path', 'image_alt', 'sort_order',
        'is_active', 'show_on_home', 'meta_title', 'meta_description', 'canonical_url', 'is_indexable',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'is_indexable' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image_path);
    }

    public function publicPath(?string $slug): string
    {
        return '/categories/'.$slug;
    }

    public function getUrlAttribute(): string
    {
        return route('categories.show', $this);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function seoName(): string
    {
        return $this->name.' — Custom Teamwear';
    }

    protected function seoFallbackDescription(): ?string
    {
        return $this->description ?: $this->name.' custom teamwear, built to order in your team colours.';
    }
}
