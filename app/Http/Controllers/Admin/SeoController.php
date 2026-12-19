<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Redirect;
use App\Models\SportCategory;
use App\Support\Activity;
use App\Support\Media;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    public const TYPES = [
        'products' => ['model' => Product::class, 'label' => 'Product', 'name' => 'name', 'route' => 'admin.products.edit'],
        'categories' => ['model' => Category::class, 'label' => 'Category', 'name' => 'name', 'route' => 'admin.categories.edit'],
        'sports' => ['model' => SportCategory::class, 'label' => 'Sport', 'name' => 'name', 'route' => 'admin.sports.edit'],
        'pages' => ['model' => Page::class, 'label' => 'Page', 'name' => 'title', 'route' => 'admin.pages.edit'],
        'posts' => ['model' => Post::class, 'label' => 'Blog post', 'name' => 'title', 'route' => 'admin.posts.edit'],
    ];

    public function index(Request $request): View
    {
        $type = array_key_exists($request->input('type'), self::TYPES) ? $request->input('type') : 'products';
        $config = self::TYPES[$type];

        $items = $config['model']::query()
            ->when($request->input('filter') === 'missing', fn ($q) => $q->where(fn ($w) => $w->whereNull('meta_title')->orWhere('meta_title', '')->orWhereNull('meta_description')->orWhere('meta_description', '')))
            ->when($request->input('filter') === 'noindex', fn ($q) => $q->where('is_indexable', false))
            ->when($request->filled('q'), fn ($q) => $q->where($config['name'], 'like', '%'.$request->input('q').'%'))
            ->orderBy($config['name'])->paginate(20)->withQueryString();

        $health = collect(self::TYPES)->map(fn ($c) => [
            'label' => $c['label'],
            'total' => $c['model']::count(),
            'missing' => $c['model']::where(fn ($w) => $w->whereNull('meta_title')->orWhere('meta_title', '')->orWhereNull('meta_description')->orWhere('meta_description', ''))->count(),
            'noindex' => $c['model']::where('is_indexable', false)->count(),
        ]);

        return view('admin.seo.index', [
            'type' => $type,
            'config' => $config,
            'items' => $items,
            'health' => $health,
            'imagesMissingAlt' => ProductImage::where(fn ($w) => $w->whereNull('alt')->orWhere('alt', ''))->count(),
            'redirectCount' => Redirect::count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['required', 'string', 'max:320'],
            'title_suffix' => ['nullable', 'string', 'max:60'],
            'robots_extra' => ['nullable', 'string', 'max:2000'],
            'google_verification' => ['nullable', 'string', 'max:120'],
            'bing_verification' => ['nullable', 'string', 'max:120'],
            'og_image' => Media::imageRules(),
        ]);

        $values = [
            'meta.title' => $request->input('meta_title'),
            'meta.description' => $request->input('meta_description'),
            // Request trimming drops the leading space, so put back the separator space.
            'seo.title_suffix' => filled($request->input('title_suffix')) ? ' '.trim($request->input('title_suffix')) : '',
            'seo.allow_indexing' => $request->boolean('allow_indexing'),
            'seo.organization_schema' => $request->boolean('organization_schema'),
            'seo.robots_extra' => (string) $request->input('robots_extra'),
            'seo.google_verification' => $request->input('google_verification'),
            'seo.bing_verification' => $request->input('bing_verification'),
        ];

        if ($request->hasFile('og_image')) {
            Media::delete(config('wellsports.seo.og_image'));
            $values['seo.og_image'] = Media::store($request->file('og_image'), 'seo');
        }

        Settings::set($values);
        Activity::log('seo.updated', 'Updated global SEO settings'.($request->boolean('allow_indexing') ? '' : ' (search indexing disabled)'));

        return redirect(route('admin.seo.index').'#global')->with('success', 'SEO settings saved.');
    }

    public function updateMeta(Request $request, string $type, int $id): RedirectResponse
    {
        $config = self::TYPES[$type] ?? abort(404);
        $item = $config['model']::findOrFail($id);

        $data = $request->validate([
            'slug' => ['required', 'alpha_dash', 'max:180', 'unique:'.$item->getTable().',slug,'.$item->id],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
        ]);
        $data['slug'] = Str::slug($data['slug']);
        $data['is_indexable'] = $request->boolean('is_indexable');

        $item->update($data);
        Activity::log('seo.meta_updated', "Updated SEO for {$config['label']} “{$item->{$config['name']}}”", $item);

        return back()->with('success', 'SEO saved for “'.$item->{$config['name']}.'”.');
    }
}
