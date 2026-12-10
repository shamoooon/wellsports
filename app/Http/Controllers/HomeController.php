<?php

namespace App\Http\Controllers;

use App\Models\SportCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $sports = Schema::hasTable('sport_categories') && SportCategory::query()->exists()
            ? SportCategory::ordered()->get()
            : collect(config('wellsports.sports'))->map(
                fn (array $sport) => (object) [
                    'number' => $sport['number'],
                    'name' => $sport['name'],
                    'href' => $sport['href'],
                    'image_path' => $sport['image_path'] ?? null,
                    'image_alt' => $sport['image_alt'] ?? $sport['name'],
                ]
            );

        return view('pages.home', [
            'sports' => $sports,
        ]);
    }
}
