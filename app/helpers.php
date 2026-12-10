<?php

use App\Support\Media;

if (! function_exists('site_link')) {
    /**
     * Turn homepage anchors ("#enquiry") into absolute homepage links when
     * the current page is not the homepage, so section links work site-wide.
     */
    function site_link(?string $href): string
    {
        $href = (string) $href;
        if ($href === '') {
            return '#';
        }
        if (str_starts_with($href, '#') && ! request()->routeIs('home')) {
            return route('home').$href;
        }

        return $href;
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path): ?string
    {
        return Media::url($path);
    }
}

if (! function_exists('render_markdown')) {
    /**
     * Render admin-authored Markdown safely (raw HTML is stripped).
     */
    function render_markdown(?string $text): string
    {
        return (string) str((string) $text)->markdown([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
