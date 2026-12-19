<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = trim((string) $request->input('q'));
        $user = $request->user();
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';

        $results = ['products' => collect(), 'inquiries' => collect(), 'customers' => collect()];

        if (mb_strlen($q) >= 2) {
            if ($user->can('products.manage')) {
                $results['products'] = Product::with('category')->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('sku', 'like', $like))->limit(10)->get();
            }
            if ($user->can('inquiries.manage')) {
                $results['inquiries'] = Enquiry::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('club', 'like', $like)->orWhere('details', 'like', $like))->latest()->limit(10)->get();
            }
            if ($user->can('customers.manage')) {
                $results['customers'] = Customer::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('company', 'like', $like))->limit(10)->get();
            }
        }

        return view('admin.search', compact('q', 'results'));
    }
}
