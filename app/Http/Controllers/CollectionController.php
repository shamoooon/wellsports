<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SportCategory;
use Illuminate\Contracts\View\View;

class CollectionController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.collection', [
            'sports' => SportCategory::ordered()->get(),
            'categories' => Category::active()->topLevel()->ordered()->get(),
            'products' => Product::published()->ordered()->with(['images', 'category'])->get(),
        ]);
    }
}
