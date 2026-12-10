<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Http\Requests\StoreQuoteRequest;
use App\Mail\NewInquiryNotification;
use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\Product;
use App\Support\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    /**
     * Store a custom teamwear enquiry and optional artwork file.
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
            'artwork_path' => $this->storeArtwork($request->file('artwork')),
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

    protected function afterSubmission(Enquiry $enquiry): void
    {
        Activity::log('inquiry.received', "New {$enquiry->typeLabel()} from {$enquiry->name} ({$enquiry->club})", $enquiry);

        $to = config('wellsports.notifications.notify_email');
        if (config('wellsports.notifications.notify_on_inquiry') && filled($to)) {
            try {
                Mail::to($to)->send(new NewInquiryNotification($enquiry));
            } catch (Throwable $e) {
                Log::warning('Inquiry notification email failed: '.$e->getMessage());
            }
        }
    }
}
