<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

/**
 * A selectable card in the kit builder (e.g. "Full Football Playing Kits").
 */
class KitOption extends Model
{
    public const STYLES = [
        'standard' => 'Standard',
        'eco' => 'Eco (green name)',
    ];

    protected $fillable = [
        'kit_group_id', 'name', 'slug', 'tagline', 'badge', 'description', 'image_path', 'style',
        'kids_price', 'adult_price', 'min_quantity', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kids_price' => 'decimal:2',
            'adult_price' => 'decimal:2',
            'min_quantity' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(KitGroup::class, 'kit_group_id');
    }

    public function sports(): BelongsToMany
    {
        return $this->belongsToMany(SportCategory::class, 'kit_option_sport');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Options offered for a sport: those linked to it, plus those linked to no sport.
     */
    public function scopeForSport(Builder $query, int $sportId): Builder
    {
        return $query->where(fn ($q) => $q->whereDoesntHave('sports')
            ->orWhereHas('sports', fn ($s) => $s->whereKey($sportId)));
    }

    public function availableFor(int $sportId): bool
    {
        $ids = $this->relationLoaded('sports') ? $this->sports->modelKeys() : $this->sports()->pluck('sport_categories.id')->all();

        return $ids === [] || in_array($sportId, $ids, true);
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image_path);
    }

    public function isEco(): bool
    {
        return $this->style === 'eco';
    }

    public static function money(null|float|string $amount): ?string
    {
        if ($amount === null || $amount === '') {
            return null;
        }

        return config('wellsports.kit_builder.currency', '£').number_format((float) $amount, 2);
    }

    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'kit';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
