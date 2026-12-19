<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSeoFields;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Activity;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    use HandlesSeoFields;

    public function index(Request $request): View
    {
        $posts = Post::with('author')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('updated_at')->paginate(15)->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post(['status' => 'draft', 'is_indexable' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['author_id'] = $request->user()->id;
        $post = Post::create($data);
        Activity::log('post.created', "Created blog post “{$post->title}”", $post);

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Post created.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validated($request, $post));
        Activity::log('post.updated', "Updated blog post “{$post->title}”", $post);

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Post saved.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        Media::delete($post->cover_path);
        $post->delete();
        Activity::log('post.deleted', "Deleted blog post “{$title}”");

        return redirect()->route('admin.posts.index')->with('success', "“{$title}” deleted.");
    }

    protected function validated(Request $request, ?Post $post = null): array
    {
        $request->merge(['slug' => $request->filled('slug') ? Str::slug($request->input('slug')) : null]);

        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:220', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string', 'max:100000'],
            'cover' => Media::imageRules(),
            'cover_alt' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            ...$this->seoRules(true),
        ]);

        $data = [
            'title' => $request->input('title'),
            'slug' => $request->input('slug') ?: Post::uniqueSlug($request->input('title'), $post?->id),
            'excerpt' => $request->input('excerpt'),
            'content' => $request->input('content'),
            'cover_alt' => $request->input('cover_alt'),
            'status' => $request->input('status'),
            'published_at' => $request->input('published_at') ?: ($request->input('status') === 'published' ? ($post?->published_at ?? now()) : null),
            ...$this->seoData($request),
        ];

        if ($request->hasFile('cover')) {
            Media::delete($post?->cover_path);
            $data['cover_path'] = Media::store($request->file('cover'), 'blog');
        } elseif ($request->boolean('remove_cover') && $post) {
            Media::delete($post->cover_path);
            $data['cover_path'] = null;
        }

        return $data;
    }
}
