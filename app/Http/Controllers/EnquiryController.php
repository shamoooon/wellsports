<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;

class EnquiryController extends Controller
{
    /**
     * Store a custom teamwear enquiry and optional artwork file.
     */
    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $shipping = config('wellsports.shipping_options')[$validated['shipping_option']];

        $artworkPath = null;
        if ($request->hasFile('artwork')) {
            $artworkPath = $request->file('artwork')->store('enquiries', 'public');
        }

        Enquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'club' => $validated['club'],
            'sport' => $validated['sport'],
            'quantity' => $validated['quantity'],
            'shipping_option' => $validated['shipping_option'],
            'shipping_regular_price' => $shipping['regular_price'],
            'shipping_sale_price' => $shipping['sale_price'],
            'details' => $validated['details'],
            'artwork_path' => $artworkPath,
            'consent_accepted' => true,
        ]);

        return redirect(route('home').'#enquiry')
            ->with('enquiry_submitted', 'Thank you — your enquiry has been received. We reply within 24 hours.');
    }
}
