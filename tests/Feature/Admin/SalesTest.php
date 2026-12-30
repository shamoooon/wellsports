<?php

namespace Tests\Feature\Admin;

use App\Mail\InquiryReply;
use App\Mail\NewInquiryNotification;
use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SalesTest extends AdminTestCase
{
    protected function submitSample(array $overrides = [])
    {
        return $this->from(route('home'))->post(route('enquiry.store'), $overrides + [
            'name' => 'Alex Taylor', 'email' => 'Alex@HillingdonFC.co.uk', 'club' => 'Hillingdon FC', 'sport' => 'Soccer',
            'quantity' => '45', 'shipping_option' => 'complete_uniform', 'details' => 'Red and white home kit.', 'consent' => '1',
        ]);
    }

    public function test_website_enquiry_reaches_admin_with_customer_history_and_notification(): void
    {
        Mail::fake();
        Storage::fake('local');

        $this->submitSample(['artwork' => [UploadedFile::fake()->image('crest.png')]])->assertSessionHas('enquiry_submitted');

        $enquiry = Enquiry::firstOrFail();
        $this->assertSame('sample', $enquiry->type);
        $this->assertSame('new', $enquiry->status);
        $this->assertSame('alex@hillingdonfc.co.uk', $enquiry->customer->email);
        $this->assertSame('Hillingdon FC', $enquiry->customer->company);
        $this->assertSame('created', $enquiry->activities()->first()->type);
        Mail::assertSent(NewInquiryNotification::class, fn ($m) => $m->hasTo('business@wellsports.co.uk'));

        // Second inquiry from the same email reuses the customer
        $this->submitSample(['details' => 'Away kit too.']);
        $this->assertSame(1, Customer::count());
        $this->assertSame(2, Customer::first()->enquiries()->count());

        $this->actingAsAdmin();
        $this->get(route('admin.inquiries.index'))->assertOk()->assertSee('Alex Taylor')->assertSee($enquiry->reference());
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('2 unread inquiries');

        $this->get(route('admin.inquiries.show', $enquiry))->assertOk()->assertSee('Red and white home kit.')->assertSee('crest');
        $this->assertNotNull($enquiry->fresh()->read_at);

        $this->get(route('admin.inquiries.file', [$enquiry, 0]))->assertOk()->assertDownload();
    }

    public function test_product_quote_request_from_product_page(): void
    {
        Mail::fake();
        $product = Product::create(['name' => 'Rugby Jersey', 'slug' => 'rugby-jersey', 'status' => 'published', 'moq' => 20]);

        $this->get(route('products.show', $product))->assertOk()->assertSee('Quote for')->assertSee('Minimum 20');

        $this->from(route('products.show', $product))->post(route('products.quote', $product), [])
            ->assertRedirect(route('products.show', $product).'#quote')
            ->assertSessionHasErrors(['name', 'email', 'company', 'quantity', 'details', 'consent']);

        $this->post(route('products.quote', $product), [
            'name' => 'Sam Lee', 'email' => 'sam@club.co.uk', 'company' => 'Northside RFC', 'phone' => '+44 7000 000000',
            'quantity' => '40', 'details' => 'Need 40 in sizes S–XXL.', 'consent' => '1',
        ])->assertRedirect(route('products.show', $product).'#quote')->assertSessionHas('quote_submitted');

        $this->assertDatabaseHas('enquiries', ['type' => 'quote', 'product_id' => $product->id, 'phone' => '+44 7000 000000', 'club' => 'Northside RFC']);
        $this->assertDatabaseHas('customers', ['email' => 'sam@club.co.uk', 'phone' => '+44 7000 000000']);

        $this->actingAsAdmin();
        $this->get(route('admin.inquiries.index', ['type' => 'quote']))->assertSee('Sam Lee')->assertSee('Rugby Jersey');
    }

    public function test_status_assignment_notes_reply_and_history(): void
    {
        Mail::fake();
        $this->submitSample();
        $enquiry = Enquiry::first();
        $admin = $this->actingAsAdmin();

        $this->put(route('admin.inquiries.update', $enquiry), ['status' => 'in_progress', 'assigned_to' => $admin->id])->assertSessionHas('success');
        $this->assertSame('in_progress', $enquiry->fresh()->status);
        $this->assertSame($admin->id, $enquiry->fresh()->assigned_to);

        $this->post(route('admin.inquiries.note', $enquiry), ['body' => 'Called — awaiting sizes.'])->assertSessionHas('success');

        $this->post(route('admin.inquiries.reply', $enquiry), ['subject' => 'Your quote', 'body' => 'Here is your quote.', 'mark_quoted' => 1])
            ->assertSessionHas('success');
        Mail::assertSent(InquiryReply::class, fn ($m) => $m->hasTo($enquiry->email) && $m->replySubject === 'Your quote');
        $this->assertSame('quoted', $enquiry->fresh()->status);

        $types = $enquiry->activities()->pluck('type')->all();
        foreach (['created', 'status', 'assigned', 'note', 'reply'] as $type) {
            $this->assertContains($type, $types);
        }
        $this->get(route('admin.inquiries.show', $enquiry))->assertSee('Called — awaiting sizes.')->assertSee('Reply emailed to customer');

        $this->post(route('admin.inquiries.reply', $enquiry), [])->assertSessionHasErrors(['subject', 'body']);
        $this->put(route('admin.inquiries.update', $enquiry), ['status' => 'bogus'])->assertSessionHasErrors('status');
    }

    public function test_filters_bulk_export_and_delete(): void
    {
        $this->submitSample();
        $this->submitSample(['name' => 'Jo Bloggs', 'email' => 'jo@x.co', 'club' => 'Uxbridge Netball', 'sport' => 'Netball']);
        [$first, $second] = Enquiry::orderBy('id')->get()->all();
        $this->actingAsAdmin();

        $this->get(route('admin.inquiries.index', ['q' => 'Netball']))->assertSee('Jo Bloggs')->assertDontSee('Alex Taylor');

        $this->post(route('admin.inquiries.bulk'), ['action' => 'won', 'ids' => [$first->id, $second->id]])->assertSessionHas('success');
        $this->assertSame(2, Enquiry::where('status', 'won')->count());
        $this->get(route('admin.inquiries.index', ['status' => 'won']))->assertSee('Jo Bloggs');

        $csv = $this->get(route('admin.inquiries.export'))->assertOk()->streamedContent();
        $this->assertStringContainsString('Uxbridge Netball', $csv);
        $this->assertStringContainsString('Reference,Date,Type', $csv);

        $this->delete(route('admin.inquiries.destroy', $first))->assertRedirect(route('admin.inquiries.index'));
        $this->assertModelMissing($first);
        $this->post(route('admin.inquiries.bulk'), ['action' => 'delete', 'ids' => [$second->id]]);
        $this->assertSame(0, Enquiry::count());
    }

    public function test_customers_list_profile_edit_export_and_delete(): void
    {
        $this->submitSample();
        $customer = Customer::first();
        $this->actingAsAdmin();

        $this->get(route('admin.customers.index'))->assertOk()->assertSee('Alex Taylor')->assertSee('Hillingdon FC');
        $this->get(route('admin.customers.show', $customer))->assertOk()->assertSee('Inquiry history')->assertSee(Enquiry::first()->reference());

        $this->put(route('admin.customers.update', $customer), ['name' => 'Alex Taylor', 'email' => 'alex@hillingdonfc.co.uk', 'company' => 'Hillingdon FC', 'phone' => '0207 000 000', 'country' => 'United Kingdom', 'notes' => 'Key account'])
            ->assertRedirect(route('admin.customers.show', $customer));
        $this->assertSame('Key account', $customer->fresh()->notes);

        $this->assertStringContainsString('United Kingdom', $this->get(route('admin.customers.export'))->streamedContent());

        $this->delete(route('admin.customers.destroy', $customer))->assertRedirect(route('admin.customers.index'));
        $this->assertSame(1, Enquiry::count());
        $this->assertNull(Enquiry::first()->customer_id);
    }

    public function test_enquiry_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->submitSample(['email' => "x$i@y.co"]);
        }
        $this->submitSample()->assertStatus(429);
    }
}
