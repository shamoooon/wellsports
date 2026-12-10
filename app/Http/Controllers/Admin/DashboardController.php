<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $days = 30;
        $start = now()->subDays($days - 1)->startOfDay();

        $daily = Enquiry::where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')->pluck('total', 'day');

        $chart = collect(range(0, $days - 1))->map(function ($i) use ($start, $daily) {
            $date = $start->copy()->addDays($i);

            return ['date' => $date, 'label' => $date->format('j M'), 'total' => (int) ($daily[$date->toDateString()] ?? 0)];
        });

        $thisMonth = Enquiry::where('created_at', '>=', now()->startOfMonth())->count();
        $lastMonth = Enquiry::whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();

        $statusCounts = Enquiry::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status');

        return view('admin.dashboard', [
            'stats' => [
                'products' => Product::count(),
                'products_published' => Product::published()->count(),
                'products_draft' => Product::where('status', 'draft')->count(),
                'categories' => Category::count(),
                'categories_active' => Category::active()->count(),
                'inquiries' => Enquiry::count(),
                'inquiries_new' => Enquiry::where('status', 'new')->count(),
                'inquiries_unread' => Enquiry::unread()->count(),
                'customers' => Customer::count(),
                'customers_month' => Customer::where('created_at', '>=', now()->startOfMonth())->count(),
                'this_month' => $thisMonth,
                'last_month' => $lastMonth,
                'won' => (int) ($statusCounts['won'] ?? 0),
                'posts' => Post::published()->count(),
                'pages' => Page::published()->count(),
                'faqs' => Faq::active()->count(),
            ],
            'chart' => $chart,
            'chartMax' => max(1, $chart->max('total')),
            'statusCounts' => $statusCounts,
            'recentInquiries' => Enquiry::with('product')->latest()->limit(6)->get(),
            'topProducts' => Product::withCount('enquiries')->whereHas('enquiries')->orderByDesc('enquiries_count')->limit(5)->get(),
            'recentActivity' => ActivityLog::with('user')->latest('id')->limit(8)->get(),
            'seoHealth' => [
                'products_missing_meta' => Product::where(fn ($q) => $q->whereNull('meta_description')->orWhere('meta_description', ''))->count(),
                'images_missing_alt' => ProductImage::where(fn ($q) => $q->whereNull('alt')->orWhere('alt', ''))->count(),
                'products_without_images' => Product::doesntHave('images')->count(),
            ],
            'greeting' => match (true) {
                now()->hour < 12 => 'Good morning',
                now()->hour < 18 => 'Good afternoon',
                default => 'Good evening',
            },
        ]);
    }
}
