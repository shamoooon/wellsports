<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Http\Requests\StoreQuoteRequest;
use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\Product;
use App\Support\InquiryNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class EnquiryController extends Controller
{
    /**
     * Store a custom teamwear enquiry and any attached files.
     */
    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $shipping = config('wellsports.shipping_options')[$validated['shipping_option']];

        $customer = Customer::fromSubmission([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['club'],
        ]);

        $enquiry = Enquiry::create([
            'type' => 'sample',
            'status' => 'new',
            'customer_id' => $customer->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'club' => $validated['club'],
            'sport' => $validated['sport'],
            'quantity' => $validated['quantity'],
            'shipping_option' => $validated['shipping_option'],
            'shipping_regular_price' => $shipping['regular_price'],
            'shipping_sale_price' => $shipping['sale_price'],
            'details' => $validated['details'],
            'kit_config' => ($files = $this->storePrivateFiles($request->file('artwork', []))) ? ['files' => $files] : null,
            'consent_accepted' => true,
        ]);

        $this->afterSubmission($enquiry);

        return redirect(route('home').'#enquiry')
            ->with('enquiry_submitted', config('wellsports.sections.enquiry.success_message'));
    }

    /**
     * Store a product-specific request for quotation.
     */
    public function quote(StoreQuoteRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->isPublished(), 404);

        $validated = $request->validated();
        $shippingKey = $validated['shipping_option'] ?? null;
        $shipping = $shippingKey ? (config('wellsports.shipping_options')[$shippingKey] ?? null) : null;

        $customer = Customer::fromSubmission([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'],
            'phone' => $validated['phone'] ?? null,
        ]);

        $enquiry = Enquiry::create([
            'type' => 'quote',
            'status' => 'new',
            'customer_id' => $customer->id,
            'product_id' => $product->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'club' => $validated['company'],
            'sport' => $product->sport?->name,
            'quantity' => $validated['quantity'],
            'shipping_option' => $shippingKey,
            'shipping_regular_price' => $shipping['regular_price'] ?? null,
            'shipping_sale_price' => $shipping['sale_price'] ?? null,
            'details' => $validated['details'],
            'artwork_path' => $this->storeArtwork($request->file('artwork')),
            'consent_accepted' => true,
        ]);

        $this->afterSubmission($enquiry);

        return redirect(route('products.show', $product).'#quote')
            ->with('quote_submitted', 'Thank you — your quotation request for '.$product->name.' has been received. We reply within 24 hours.');
    }

    protected function storeArtwork(?UploadedFile $file): ?string
    {
        return $file ? $file->store('enquiries', 'public') : null;
    }

    /**
     * Customer files of any type go on the private disk under a random name, so an
     * uploaded script or HTML page can never be run or opened from the website.
     * Admins download them through the authenticated inquiry screen.
     *
     * @param  array<int, UploadedFile>  $uploads
     * @return list<array{path: string, name: string, kind: string, disk: string}>
     */
    protected function storePrivateFiles(array $uploads): array
    {
        return array_values(array_map(function (UploadedFile $file) {
            $extension = preg_replace('/[^a-z0-9]/', '', strtolower($file->getClientOriginalExtension())) ?: 'bin';

            return [
                'path' => $file->storeAs('enquiries', Str::random(40).'.'.substr($extension, 0, 12), 'local'),
                'name' => mb_substr($file->getClientOriginalName(), 0, 160),
                'kind' => 'Customer artwork',
                'disk' => 'local',
            ];
        }, $uploads));
    }

    protected function afterSubmission(Enquiry $enquiry): void
    {
        InquiryNotifier::received($enquiry);
    }
}
