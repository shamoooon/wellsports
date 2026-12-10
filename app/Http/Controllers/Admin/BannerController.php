<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Support\Activity;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners.index', ['banners' => Banner::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.banners.form', ['banner' => new Banner(['is_active' => true, 'primary_href' => '#enquiry'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) Banner::max('sort_order') + 1;
        $banner = Banner::create($data);
        Activity::log('banner.created', 'Created hero banner “'.str_replace("\n", ' ', $banner->title_lines).'”', $banner);

        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->validated($request, $banner));
        Activity::log('banner.updated', 'Updated hero banner “'.str_replace("\n", ' ', $banner->title_lines).'”', $banner);

        return redirect()->route('admin.banners.edit', $banner)->with('success', 'Banner saved.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        Media::delete($banner->image_path);
        $banner->delete();
        Activity::log('banner.deleted', 'Deleted a hero banner');

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach (array_values($ids) as $i => $id) {
            Banner::whereKey($id)->update(['sort_order' => $i + 1]);
        }
        Activity::log('banner.reordered', 'Reordered hero banners');

        return response()->json(['ok' => true]);
    }

    protected function validated(Request $request, ?Banner $banner = null): array
    {
        $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:160'],
            'title_lines' => ['required', 'string', 'max:255'],
            'title_accent' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'primary_label' => ['nullable', 'string', 'max:80'],
            'primary_href' => ['nullable', 'string', 'max:255'],
            'secondary_label' => ['nullable', 'string', 'max:80'],
            'secondary_href' => ['nullable', 'string', 'max:255'],
            'image' => Media::imageRules(! $banner?->image_path),
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], ['image.required' => 'Upload a banner image.']);

        $data = $request->only(['eyebrow', 'title_lines', 'title_accent', 'subtitle', 'primary_label', 'primary_href', 'secondary_label', 'secondary_href', 'image_alt']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            Media::delete($banner?->image_path);
            $data['image_path'] = Media::store($request->file('image'), 'banners');
        }

        return $data;
    }
}
