<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'eyebrow', 'title_lines', 'title_accent', 'subtitle', 'primary_label', 'primary_href',
        'secondary_label', 'secondary_href', 'image_path', 'image_alt', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image_path);
    }

    /**
     * Shape the banner like the original config slide so the hero view
     * renders database and fallback slides identically.
     */
    public function toSlide(): array
    {
        return [
            'eyebrow' => $this->eyebrow,
            'title_lines' => array_values(array_filter(array_map('trim', preg_split('/\r?\n|\|/', (string) $this->title_lines)))),
            'title_accent' => $this->title_accent,
            'subtitle' => $this->subtitle,
            'primary_cta' => $this->primary_label ? ['label' => $this->primary_label, 'href' => $this->buttonHref($this->primary_href, '#enquiry')] : null,
            'secondary_cta' => $this->secondary_label ? ['label' => $this->secondary_label, 'href' => $this->buttonHref($this->secondary_href, '#')] : null,
            'image' => $this->image_path,
            'image_alt' => $this->image_alt,
        ];
    }

    private function buttonHref(?string $href, string $fallback): string
    {
        $href = trim((string) $href);

        return preg_match('~^(?:[/\#]|https?://|mailto:|tel:)~i', $href) ? $href : $fallback;
    }
}
