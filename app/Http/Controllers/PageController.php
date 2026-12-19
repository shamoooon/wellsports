<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function show(Page $page): View
    {
        abort_unless($page->status === 'published', 404);

        return view('pages.page', [
            'page' => $page,
            'seo' => [
                'title' => $page->seoTitle(),
                'description' => $page->seoDescription(),
                'canonical' => $page->seoCanonical(),
                'robots' => $page->seoRobots(),
                'schema' => filled($page->schema_markup) && json_decode($page->schema_markup) !== null ? $page->schema_markup : null,
            ],
        ]);
    }

    public function faq(): View
    {
        $faqs = Faq::active()->ordered()->get();

        $schema = $faqs->isEmpty() ? null : json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn (Faq $f) => [
                '@type' => 'Question',
                'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f->answer)],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return view('pages.faq', [
            'groups' => $faqs->groupBy(fn ($f) => $f->group ?: 'General'),
            'seo' => [
                'title' => 'Frequently Asked Questions'.config('wellsports.seo.title_suffix'),
                'description' => 'Answers to common questions about ordering custom teamwear from '.config('wellsports.brand.name').'.',
                'canonical' => route('faq'),
                'schema' => $schema,
            ],
        ]);
    }
}
