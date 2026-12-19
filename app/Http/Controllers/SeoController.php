<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SportCategory;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => null, 'priority' => '1.0'],
            ['loc' => route('products.index'), 'lastmod' => null, 'priority' => '0.9'],
        ]);

        $add = function ($items) use ($urls) {
            foreach ($items as $item) {
                if (($item->is_indexable ?? true) && ! filled($item->canonical_url)) {
                    $urls->push(['loc' => url($item->publicPath($item->slug)), 'lastmod' => $item->updated_at?->toAtomString(), 'priority' => '0.8']);
                }
            }
        };

        if (config('wellsports.seo.allow_indexing', true)) {
            $add(Category::active()->ordered()->get());
            $add(SportCategory::ordered()->get());
            $add(Product::published()->ordered()->get());
            $add(Page::published()->get());
            $add(Post::published()->latest('published_at')->get());
            if (\App\Models\Faq::active()->exists()) {
                $urls->push(['loc' => route('faq'), 'lastmod' => null, 'priority' => '0.5']);
            }
            if (Post::published()->exists()) {
                $urls->push(['loc' => route('blog.index'), 'lastmod' => null, 'priority' => '0.6']);
            }
        }

        return response()->view('seo.sitemap', ['urls' => $urls], 200)->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $lines = ['User-agent: *'];
        if (config('wellsports.seo.allow_indexing', true)) {
            $lines[] = 'Disallow: /admin';
        } else {
            $lines[] = 'Disallow: /';
        }
        $extra = trim((string) config('wellsports.seo.robots_extra'));
        if ($extra !== '') {
            $lines[] = $extra;
        }
        $lines[] = '';
        $lines[] = 'Sitemap: '.route('sitemap');

        return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain');
    }
}
