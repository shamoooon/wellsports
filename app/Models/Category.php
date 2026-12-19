<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasSeo;

    protected $fillable = [
        'parent_id', 'name', 'slug', 'tag', 'description', 'image_path', 'image_alt', 'sort_order',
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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Subcategories. Categories nest one level deep only.
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Categories visible on the website: a hidden main category also hides
     * its subcategories.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('parent_id')->orWhereHas('parent', fn ($p) => $p->where('is_active', true)));
    }

    public function scopeTopLevel(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Main categories in display order with their subcategories loaded.
     */
    public static function tree(): Collection
    {
        return static::topLevel()->ordered()->with('children')->get();
    }

    public function isVisible(): bool
    {
        return $this->is_active && ($this->parent_id === null || (bool) $this->parent?->is_active);
    }

    /**
     * Ids whose products belong on this category's page: itself and its
     * subcategories.
     *
     * @return list<int>
     */
    public function familyIds(): array
    {
        return [$this->id, ...$this->children()->pluck('id')->all()];
    }

    public function getFullNameAttribute(): string
    {
        return $this->parent ? $this->parent->name.' › '.$this->name : $this->name;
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
