<?php

namespace App\Models\Concerns;

use App\Models\Redirect;
use Illuminate\Support\Str;

/**
 * Shared SEO helpers for publicly routable models. Models implement
 * publicPath(?string $slug) to describe their frontend URL.
 */
trait HasSeo
{
    public static function bootHasSeo(): void
    {
        static::updating(function ($model) {
            if ($model->isDirty('slug') && $model->getOriginal('slug')) {
                $from = $model->publicPath($model->getOriginal('slug'));
                $to = $model->publicPath($model->slug);
                if ($from && $to && $from !== $to) {
                    Redirect::where('from_path', $to)->delete();
                    Redirect::updateOrCreate(['from_path' => $from], ['to_path' => $to, 'status_code' => 301]);
                    // Repoint older redirects so chains never form.
                    Redirect::where('to_path', $from)->update(['to_path' => $to]);
                }
            }
        });
    }

    public function seoTitle(): string
    {
        $suffix = config('wellsports.seo.title_suffix', ' | '.config('wellsports.brand.name'));

        return $this->meta_title ?: Str::limit($this->seoName(), 60, '').$suffix;
    }

    public function seoDescription(): ?string
    {
        return $this->meta_description ?: Str::limit(strip_tags((string) $this->seoFallbackDescription()), 158);
    }

    public function seoCanonical(): string
    {
        return $this->canonical_url ?: url($this->publicPath($this->slug));
    }

    public function seoRobots(): string
    {
        $indexable = ($this->is_indexable ?? true) && config('wellsports.seo.allow_indexing', true);

        return $indexable ? 'index, follow' : 'noindex, nofollow';
    }

    public function seoMissing(): array
    {
        $missing = [];
        if (blank($this->meta_title)) {
            $missing[] = 'title';
        }
        if (blank($this->meta_description)) {
            $missing[] = 'description';
        }

        return $missing;
    }

    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
