<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasSeo;

    public const STATUSES = ['draft' => 'Draft', 'published' => 'Published'];

    protected $fillable = [
        'category_id', 'sport_category_id', 'name', 'slug', 'sku', 'short_description', 'description',
        'specifications', 'options', 'price', 'price_unit', 'price_tiers', 'moq', 'lead_time',
        'status', 'is_featured', 'sort_order', 'published_at',
        'meta_title', 'meta_description', 'canonical_url', 'is_indexable', 'schema_markup',
    ];

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'options' => 'array',
            'price_tiers' => 'array',
            'price' => 'decimal:2',
            'moq' => 'integer',
            'is_featured' => 'boolean',
            'is_indexable' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(SportCategory::class, 'sport_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany(['is_primary' => 'max', 'id' => 'min']);
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('category_id')->orWhereHas('category', fn ($c) => $c->active()));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('name');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && ($this->published_at === null || $this->published_at->isPast());
    }

    public function getImageUrlAttribute(): ?string
    {
        $image = $this->relationLoaded('images') ? $this->images->first() : $this->primaryImage;

        return $image ? Media::url($image->path) : $this->category?->image_url;
    }

    public function getImageAltAttribute(): string
    {
        $image = $this->relationLoaded('images') ? $this->images->first() : $this->primaryImage;

        return $image?->alt ?: $this->name;
    }

    public function getUrlAttribute(): string
    {
        return route('products.show', $this);
    }

    public function formattedPrice(): ?string
    {
        if ($this->price === null) {
            return null;
        }

        return config('wellsports.catalogue.currency', '£').number_format((float) $this->price, 2);
    }

    /**
     * Unit rate for a quantity from the admin's quantity ranges, falling back to the base price.
     */
    public function unitPriceFor(int $quantity): ?float
    {
        foreach ($this->price_tiers ?? [] as $i => $tier) {
            $max = $tier['max_qty'] ?? (isset($this->price_tiers[$i + 1]) ? $this->price_tiers[$i + 1]['min_qty'] - 1 : null);
            if ($quantity >= $tier['min_qty'] && ($max === null || $quantity <= $max)) {
                return (float) $tier['price'];
            }
        }

        return $this->price !== null ? (float) $this->price : null;
    }

    public function publicPath(?string $slug): string
    {
        return '/products/'.$slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function seoName(): string
    {
        return $this->name;
    }

    protected function seoFallbackDescription(): ?string
    {
        return $this->short_description ?: $this->description;
    }

    /**
     * schema.org Product markup, or the admin's custom JSON-LD override.
     */
    public function schemaJson(): ?string
    {
        if (filled($this->schema_markup)) {
            return json_decode($this->schema_markup) !== null ? $this->schema_markup : null;
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $this->name,
            'description' => $this->seoDescription(),
            'url' => $this->seoCanonical(),
            'brand' => ['@type' => 'Brand', 'name' => config('wellsports.brand.name')],
        ];
        if ($this->sku) {
            $data['sku'] = $this->sku;
        }
        if ($this->category) {
            $data['category'] = $this->category->name;
        }
        $images = $this->images->map(fn ($i) => Media::url($i->path))->filter()->values()->all();
        if ($images) {
            $data['image'] = $images;
        }
        if ($this->price !== null) {
            $data['offers'] = [
                '@type' => 'Offer',
                'price' => (string) $this->price,
                'priceCurrency' => config('wellsports.catalogue.currency_code', 'GBP'),
                'availability' => 'https://schema.org/InStock',
                'url' => $this->seoCanonical(),
            ];
            if ($this->moq) {
                $data['offers']['eligibleQuantity'] = ['@type' => 'QuantitativeValue', 'minValue' => $this->moq];
            }
        }

        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
