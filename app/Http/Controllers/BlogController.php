<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('pages.blog-index', [
            'posts' => Post::published()->latest('published_at')->latest('id')->paginate(9),
            'seo' => [
                'title' => 'News & Insights'.config('wellsports.seo.title_suffix'),
                'description' => 'Teamwear guides, kit launches and news from '.config('wellsports.brand.name').'.',
                'canonical' => route('blog.index'),
            ],
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === 'published' && ($post->published_at === null || $post->published_at->isPast()), 404);

        return view('pages.blog-show', [
            'post' => $post,
            'recent' => Post::published()->whereKeyNot($post->id)->latest('published_at')->limit(3)->get(),
            'seo' => [
                'title' => $post->seoTitle(),
                'description' => $post->seoDescription(),
                'canonical' => $post->seoCanonical(),
                'robots' => $post->seoRobots(),
                'image' => $post->cover_url,
                'type' => 'article',
                'schema' => $post->schemaJson(),
            ],
        ]);
    }
}
