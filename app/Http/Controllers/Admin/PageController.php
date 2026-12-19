<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSeoFields;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    use HandlesSeoFields;

    /** Slugs the website links to automatically when published. */
    public const LINKED_SLUGS = [
        'privacy-policy' => 'Footer “Privacy” link',
        'terms' => 'Footer “Terms” link',
        'size-guide' => 'Size guide strip link',
    ];

    public function index(Request $request): View
    {
        $pages = Page::when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('updated_at')->paginate(20)->withQueryString();

        return view('admin.pages.index', ['pages' => $pages, 'linked' => self::LINKED_SLUGS]);
    }

    public function create(Request $request): View
    {
        $slug = array_key_exists($request->input('slug'), self::LINKED_SLUGS) ? $request->input('slug') : null;

        return view('admin.pages.form', [
            'page' => new Page(['status' => 'draft', 'is_indexable' => true, 'slug' => $slug, 'title' => $slug ? Str::headline($slug) : null]),
            'linked' => self::LINKED_SLUGS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $page = Page::create($this->validated($request));
        Activity::log('page.created', "Created page “{$page->title}”", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page created.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', ['page' => $page, 'linked' => self::LINKED_SLUGS]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $page->update($this->validated($request, $page));
        Activity::log('page.updated', "Updated page “{$page->title}”", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page saved.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $title = $page->title;
        $page->delete();
        Activity::log('page.deleted', "Deleted page “{$title}”");

        return redirect()->route('admin.pages.index')->with('success', "“{$title}” deleted.");
    }

    protected function validated(Request $request, ?Page $page = null): array
    {
        $request->merge(['slug' => $request->filled('slug') ? Str::slug($request->input('slug')) : null]);

        $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'alpha_dash', 'max:180', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string', 'max:100000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            ...$this->seoRules(true),
        ]);

        return [
            'title' => $request->input('title'),
            'slug' => $request->input('slug') ?: Page::uniqueSlug($request->input('title'), $page?->id),
            'excerpt' => $request->input('excerpt'),
            'content' => $request->input('content'),
            'status' => $request->input('status'),
            ...$this->seoData($request),
        ];
    }
}
