<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SportCategory extends Model
{
    use HasSeo;

    /**
     * Mass-assignable attributes for sport category banners.
     *
     * @var list<string>
     */
    protected $fillable = [
        'number',
        'slug',
        'name',
        'description',
        'image_path',
        'image_alt',
        'href',
        'sort_order',
        'is_active',
        'meta_title',
        'meta_description',
        'canonical_url',
        'is_indexable',
    ];

    /**
     * Attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_indexable' => 'boolean',
        ];
    }

    /**
     * Scope to active sport categories ordered for display.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image_path);
    }

    /**
     * Where the homepage sport card links. A custom link set in the admin
     * wins; otherwise the card opens the sport's product page.
     */
    public function link(): string
    {
        if (filled($this->href) && $this->href !== '#enquiry') {
            return $this->href;
        }

        return route('sports.show', $this);
    }

    public function getUrlAttribute(): string
    {
        return $this->link();
    }

    public function publicPath(?string $slug): string
    {
        return '/sports/'.$slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function seoName(): string
    {
        return $this->name.' Teamwear';
    }

    protected function seoFallbackDescription(): ?string
    {
        return $this->description ?: 'Custom '.$this->name.' teamwear and match kits, made to order in your club colours.';
    }
}
