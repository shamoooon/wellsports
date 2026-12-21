<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSeoFields;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SportCategory;
use App\Support\Activity;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    use HandlesSeoFields;

    public function index(Request $request): View
    {
        $sort = in_array($request->input('sort'), ['name', 'created_at', 'updated_at', 'price', 'sort_order'], true) ? $request->input('sort') : 'updated_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $products = Product::with(['category.parent', 'images'])->withCount('enquiries')
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->input('q')).'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('sku', 'like', $like)->orWhere('short_description', 'like', $like));
            })
            ->when($request->filled('category'), fn ($q) => $q->whereIn('category_id', Category::find($request->integer('category'))?->familyIds() ?? []))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->input('featured') === '1', fn ($q) => $q->where('is_featured', true))
            ->orderBy($sort, $dir)
            ->paginate((int) $request->input('per_page', 15))->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::tree(),
            'counts' => [
                'all' => Product::count(),
                'published' => Product::where('status', 'published')->count(),
                'draft' => Product::where('status', 'draft')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product(['status' => 'draft', 'is_indexable' => true])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $product = DB::transaction(function () use ($request, $data) {
            $product = Product::create($data);
            $this->storeUploadedImages($request, $product);

            return $product;
        });

        Activity::log('product.created', "Created product “{$product->name}”", $product);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product created.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');

        return view('admin.products.form', $this->formData($product));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);

        DB::transaction(function () use ($request, $product, $data) {
            $product->update($data);
            $this->storeUploadedImages($request, $product);
        });

        Activity::log('product.updated', "Updated product “{$product->name}”", $product, ['changed' => array_keys($product->getChanges())]);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product saved.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $this->deleteWithFiles($product);

        Activity::log('product.deleted', "Deleted product “{$name}”");

        return redirect()->route('admin.products.index')->with('success', "“{$name}” deleted.");
    }

    public function duplicate(Product $product): RedirectResponse
    {
        $copy = $product->replicate(['published_at']);
        $copy->name = $product->name.' (copy)';
        $copy->slug = Product::uniqueSlug($copy->name);
        $copy->sku = null;
        $copy->status = 'draft';
        $copy->save();

        foreach ($product->images as $image) {
            // Shared file reference; deleting either copy keeps bundled assets and only removes uploads it owns.
            $copy->images()->create($image->only(['path', 'alt', 'sort_order', 'is_primary']));
        }

        Activity::log('product.created', "Duplicated “{$product->name}” as a draft", $copy);

        return redirect()->route('admin.products.edit', $copy)->with('success', 'Product duplicated as a draft.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['publish', 'unpublish', 'feature', 'unfeature', 'delete'])],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:products,id'],
        ]);

        $query = Product::whereIn('id', $data['ids']);
        $count = count($data['ids']);

        match ($data['action']) {
            'publish' => $query->each(fn ($p) => $p->update(['status' => 'published', 'published_at' => $p->published_at ?? now()])),
            'unpublish' => $query->update(['status' => 'draft']),
            'feature' => $query->update(['is_featured' => true]),
            'unfeature' => $query->update(['is_featured' => false]),
            'delete' => $query->with('images')->get()->each(fn ($p) => $this->deleteWithFiles($p)),
        };

        Activity::log('product.bulk_'.$data['action'], ucfirst($data['action'])." applied to {$count} product(s)", null, ['ids' => $data['ids']]);

        return back()->with('success', "Updated {$count} product(s).");
    }

    /**
     * Delete a product and any uploaded files no other product still uses.
     */
    protected function deleteWithFiles(Product $product): void
    {
        $paths = $product->images->pluck('path');
        $product->delete();

        foreach ($paths as $path) {
            if (! \App\Models\ProductImage::where('path', $path)->exists()) {
                Media::delete($path);
            }
        }
    }

    protected function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::tree(),
            'sports' => SportCategory::orderBy('sort_order')->get(),
        ];
    }

    protected function validated(Request $request, ?Product $product = null): array
    {
        $request->merge(['slug' => $request->filled('slug') ? \Illuminate\Support\Str::slug($request->input('slug')) : null]);

        $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'alpha_dash', Rule::unique('products', 'slug')->ignore($product?->id)],
            'sku' => ['nullable', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product?->id)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sport_category_id' => ['nullable', 'exists:sport_categories,id'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:30000'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'price_unit' => ['nullable', 'string', 'max:40'],
            'moq' => ['nullable', 'integer', 'min:1', 'max:10000000'],
            'lead_time' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(array_keys(Product::STATUSES))],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'specifications' => ['nullable', 'array'],
            'specifications.*.label' => ['nullable', 'string', 'max:120'],
            'specifications.*.value' => ['nullable', 'string', 'max:500'],
            'options' => ['nullable', 'array'],
            'options.*.name' => ['nullable', 'string', 'max:80'],
            'options.*.values' => ['nullable', 'string', 'max:500'],
            'price_tiers' => ['nullable', 'array'],
            'price_tiers.*.min_qty' => ['nullable', 'required_with:price_tiers.*.max_qty,price_tiers.*.price', 'integer', 'min:1', 'max:10000000'],
            'price_tiers.*.max_qty' => ['nullable', 'integer', 'min:1', 'max:10000000', 'gte:price_tiers.*.min_qty'],
            'price_tiers.*.price' => ['nullable', 'required_with:price_tiers.*.min_qty', 'numeric', 'min:0', 'max:9999999'],
            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => Media::imageRules(),
            ...$this->seoRules(true),
        ], [
            'images.*.image' => 'Each gallery file must be an image.',
            'images.*.max' => 'Each image must be 5 MB or smaller.',
            'price_tiers.*.min_qty.required_with' => 'Each rate needs a “From qty”.',
            'price_tiers.*.price.required_with' => 'Each quantity range needs a rate.',
            'price_tiers.*.max_qty.gte' => '“To qty” must be greater than or equal to “From qty”.',
        ]);

        $tiers = collect($this->rows($request, 'price_tiers', ['min_qty', 'max_qty', 'price']))
            ->filter(fn ($t) => $t['min_qty'] !== '' && $t['price'] !== '')
            ->map(fn ($t) => [
                'min_qty' => (int) $t['min_qty'],
                'max_qty' => $t['max_qty'] !== '' ? (int) $t['max_qty'] : null,
                'price' => (float) $t['price'],
            ])
            ->sortBy('min_qty')->values()->all();

        // Ranges must not overlap. A blank "To qty" runs up to the next range, or "and above" on the last one.
        foreach ($tiers as $i => $tier) {
            $next = $tiers[$i + 1] ?? null;
            if ($next && ($tier['min_qty'] === $next['min_qty'] || ($tier['max_qty'] !== null && $tier['max_qty'] >= $next['min_qty']))) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'price_tiers' => "Quantity range starting at {$tier['min_qty']} overlaps the range starting at {$next['min_qty']}.",
                ]);
            }
        }

        $status = $request->input('status');
        $publishedAt = $request->input('published_at');
        if ($status === 'published' && ! $publishedAt) {
            $publishedAt = $product?->published_at ?? now();
        }

        return [
            'name' => $request->input('name'),
            'slug' => $request->input('slug') ?: Product::uniqueSlug($request->input('name'), $product?->id),
            'sku' => $request->input('sku') ?: null,
            'category_id' => $request->input('category_id') ?: null,
            'sport_category_id' => $request->input('sport_category_id') ?: null,
            'short_description' => $request->input('short_description'),
            'description' => $request->input('description'),
            'price' => $request->filled('price') ? $request->input('price') : null,
            'price_unit' => $request->input('price_unit'),
            'moq' => $request->filled('moq') ? (int) $request->input('moq') : null,
            'lead_time' => $request->input('lead_time'),
            'status' => $status,
            'published_at' => $publishedAt,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'specifications' => $this->rows($request, 'specifications', ['label', 'value']) ?: null,
            'options' => $this->rows($request, 'options', ['name', 'values']) ?: null,
            'price_tiers' => $tiers ?: null,
            ...$this->seoData($request),
        ];
    }

    protected function storeUploadedImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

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
    }
}
