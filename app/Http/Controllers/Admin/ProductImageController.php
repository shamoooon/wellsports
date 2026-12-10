<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\Activity;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function index(Request $request): View
    {
        $images = ProductImage::with('product')
            ->when($request->filled('product'), fn ($q) => $q->where('product_id', $request->input('product')))
            ->when($request->input('filter') === 'missing_alt', fn ($q) => $q->where(fn ($w) => $w->whereNull('alt')->orWhere('alt', '')))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('alt', 'like', '%'.$request->input('q').'%')
                ->orWhereHas('product', fn ($p) => $p->where('name', 'like', '%'.$request->input('q').'%'))))
            ->latest('id')
            ->paginate(24)->withQueryString();

        return view('admin.media.index', [
            'images' => $images,
            'products' => Product::orderBy('name')->get(['id', 'name']),
            'missingAlt' => ProductImage::where(fn ($w) => $w->whereNull('alt')->orWhere('alt', ''))->count(),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => Media::imageRules(true),
        ], ['images.*.image' => 'Each file must be an image.', 'images.*.max' => 'Each image must be 5 MB or smaller.']);

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $order = (int) $product->images()->max('sort_order');

        foreach ($request->file('images') as $file) {
            $product->images()->create([
                'path' => Media::store($file, 'products'),
                'alt' => $product->name,
                'sort_order' => ++$order,
                'is_primary' => ! $hasPrimary,
            ]);
            $hasPrimary = true;
        }

        Activity::log('image.created', 'Uploaded '.count($request->file('images'))." image(s) to “{$product->name}”", $product);

        return back()->with('success', 'Images uploaded.');
    }

    public function update(Request $request, ProductImage $image): RedirectResponse|JsonResponse
    {
        $request->validate([
            'alt' => ['nullable', 'string', 'max:255'],
            'file' => Media::imageRules(),
        ]);

        $data = ['alt' => $request->input('alt')];

        if ($request->hasFile('file')) {
            $old = $image->path;
            $data['path'] = Media::store($request->file('file'), 'products');
            if (! ProductImage::where('path', $old)->whereKeyNot($image->id)->exists()) {
                Media::delete($old);
            }
        }

        $image->update($data);
        Activity::log('image.updated', ($request->hasFile('file') ? 'Replaced' : 'Updated alt text for').' an image of “'.$image->product?->name.'”', $image->product);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'url' => $image->url, 'alt' => $image->alt]);
        }

        return back()->with('success', $request->hasFile('file') ? 'Image replaced.' : 'Image details saved.');
    }

    public function primary(ProductImage $image): RedirectResponse
    {
        ProductImage::where('product_id', $image->product_id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        Activity::log('image.updated', 'Set main image for “'.$image->product?->name.'”', $image->product);

        return back()->with('success', 'Main image updated.');
    }

    public function reorder(Request $request, Product $product): JsonResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];

        foreach (array_values($ids) as $position => $id) {
            $product->images()->whereKey($id)->update(['sort_order' => $position + 1]);
        }

        return response()->json(['ok' => true]);
    }

    public function destroy(ProductImage $image): RedirectResponse
    {
        $product = $image->product;
        if (! ProductImage::where('path', $image->path)->whereKeyNot($image->id)->exists()) {
            Media::delete($image->path);
        }
        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary && $product) {
            $product->images()->orderBy('sort_order')->first()?->update(['is_primary' => true]);
        }

        Activity::log('image.deleted', 'Deleted an image from “'.$product?->name.'”', $product);

        return back()->with('success', 'Image deleted.');
    }
}
