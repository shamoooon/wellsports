<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SportCategory extends Model
{
    /**
     * Mass-assignable attributes for sport category banners.
     *
     * @var list<string>
     */
    protected $fillable = [
        'number',
        'slug',
        'name',
        'image_path',
        'image_alt',
        'href',
        'sort_order',
        'is_active',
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
}
