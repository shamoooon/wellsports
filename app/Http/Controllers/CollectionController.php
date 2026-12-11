<?php

namespace App\Http\Controllers;

use App\Models\SportCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class CollectionController extends Controller
{
    public function __invoke(): View
    {
        $sports = Schema::hasTable('sport_categories') && SportCategory::query()->exists()
            ? SportCategory::ordered()->get()
            : collect(config('wellsports.sports'))->map(
                fn (array $sport) => (object) [
                    'number' => $sport['number'],
                    'slug' => strtolower($sport['name']),
                    'name' => $sport['name'],
                    'image_path' => $sport['image_path'] ?? null,
                    'image_alt' => $sport['image_alt'] ?? $sport['name'],
                ]
            );

        return view('pages.collection', [
            'sports' => $sports,
            'products' => config('wellsports.categories'),
            'items' => config('wellsports.collection_items'),
        ]);
    }
}
