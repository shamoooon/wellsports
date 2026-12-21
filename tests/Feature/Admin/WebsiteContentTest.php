<?php

namespace Tests\Feature\Admin;

use App\Models\Banner;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use Database\Seeders\BannerSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class WebsiteContentTest extends AdminTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_hero_banners_crud_order_and_visibility(): void
    {
        $this->actingAsAdmin();
        $this->seed(BannerSeeder::class);
        $defaults = config('wellsports.hero_slides');
        $this->assertSame(count($defaults), Banner::count());
        $this->get('/')->assertSee($defaults[0]['image'])->assertSee($defaults[0]['title_lines'][0]);

        $this->post(route('admin.banners.store'), [
            'eyebrow' => 'New season', 'title_lines' => "Season\nTwenty-seven", 'title_accent' => 'Is here', 'subtitle' => 'Fresh kits.',
            'primary_label' => 'Shop kits', 'primary_href' => '/products', 'image' => UploadedFile::fake()->image('s.jpg', 1600, 800), 'image_alt' => 'Kit', 'is_active' => 1,
        ])->assertRedirect(route('admin.banners.index'));
        $banner = Banner::latest('id')->first();
        $this->get('/')->assertSee('Twenty-seven')->assertSee('Is here')->assertSee($banner->image_url)
            ->assertSee(sprintf('01 / %02d', count($defaults) + 1));

        $this->post(route('admin.banners.store'), ['title_lines' => 'No image'])->assertSessionHasErrors('image');

        $ids = Banner::ordered()->pluck('id')->all();
        array_unshift($ids, array_pop($ids));
        $this->postJson(route('admin.banners.reorder'), ['ids' => $ids])->assertOk();
        $this->get('/')->assertSeeInOrder(['Twenty-seven', $defaults[0]['title_lines'][0]]);

        $this->put(route('admin.banners.update', $banner), ['title_lines' => "Season\nTwenty-seven", 'is_active' => 0]);
        $this->get('/')->assertDontSee('Twenty-seven')->assertDontSee($banner->image_url)
            ->assertSee(sprintf('01 / %02d', count($defaults)));

        $this->delete(route('admin.banners.destroy', $banner))->assertRedirect();
        $this->assertModelMissing($banner);

        $first = Banner::ordered()->firstOrFail();
        Banner::whereKeyNot($first->id)->update(['is_active' => false]);
        $this->get('/')->assertSee($first->image_url)->assertDontSee('id="hero-tabs"', false);
        $first->update(['is_active' => false]);
        $this->get('/')->assertDontSee('id="stage"', false)->assertDontSee($first->image_url);
    }

    public function test_homepage_sections_are_editable_and_live(): void
    {
        $this->actingAsAdmin();
        $this->get('/')->assertSee('Sectors we serve')->assertSee('Built for the team. Ready for the game');

        $this->put(route('admin.sections.update', 'kit'), [
            'sections__kit__eyebrow' => '02 / Partners',
            'sections__kit__title' => 'Who we kit out',
            'sections__kit__intro' => 'Clubs of every size.',
            'sections__kit__strip' => 'Made for match day',
            'kit_cards' => [
                ['title' => 'Academies', 'description' => 'Youth academies.', 'bullets' => "Junior sizing\nBulk packs", 'link_label' => 'Talk to us →', 'href' => '#enquiry', 'image_file' => UploadedFile::fake()->image('a.jpg')],
                ['title' => '', 'description' => '', 'bullets' => '', 'link_label' => '', 'href' => ''],
            ],
        ])->assertRedirect(route('admin.sections.edit', 'kit'));

        $home = $this->get('/')->assertOk();
        $home->assertSee('Who we kit out')->assertSee('Made for match day')->assertSee('Academies')->assertSee('Junior sizing')
            ->assertDontSee('Sectors we serve')->assertDontSee('Explore wholesale');
        $this->assertCount(1, config('wellsports.kit_cards'));
        $this->assertSame('01', config('wellsports.kit_cards.0.number'));

        // Process steps & trust strip
        $this->put(route('admin.sections.update', 'process'), [
            'sections__process__eyebrow' => '03 / Steps', 'sections__process__title' => "Four steps\nto kit", 'sections__process__intro' => 'Simple.',
            'process_steps' => [['title' => 'Brief', 'description' => 'Tell us.'], ['title' => 'Deliver', 'description' => 'We ship.']],
        ]);
        $this->get('/')->assertSee('Four steps<br>', false)->assertSeeInOrder(['Brief', 'Deliver']);
    }

    public function test_enquiry_form_options_and_shipping_prices_are_editable(): void
    {
        $this->actingAsAdmin();
        $this->put(route('admin.sections.update', 'enquiry'), [
            'sections__enquiry__eyebrow' => 'Get started', 'sections__enquiry__title' => 'Let’s talk', 'sections__enquiry__intro' => 'We reply fast.',
            'sections__enquiry__success_message' => 'Got it — speak soon!',
            'enquiry_sports' => "Hockey\nLacrosse",
            'shipping_options__single_product' => ['label' => 'Single item', 'description' => 'One piece', 'sale_price' => 30, 'regular_price' => 50, 'currency' => '£'],
            'shipping_options__complete_uniform' => ['label' => 'Full kit', 'description' => 'Everything', 'sale_price' => 49, 'regular_price' => 69, 'currency' => '£'],
        ])->assertSessionHas('success');

        $this->get('/')->assertSee('Lacrosse')->assertSee('£30')->assertSee('£69')->assertSee('Single item');

        $this->post(route('enquiry.store'), [
            'name' => 'A', 'email' => 'a@b.co', 'club' => 'C', 'sport' => 'Hockey', 'quantity' => '1', 'shipping_option' => 'single_product', 'details' => 'x', 'consent' => 1,
        ])->assertSessionHas('enquiry_submitted', 'Got it — speak soon!');
        $this->assertDatabaseHas('enquiries', ['sport' => 'Hockey', 'shipping_sale_price' => 30, 'shipping_regular_price' => 50]);

        $this->post(route('enquiry.store'), ['name' => 'A', 'email' => 'a@b.co', 'club' => 'C', 'sport' => 'Soccer', 'quantity' => '1', 'shipping_option' => 'single_product', 'details' => 'x', 'consent' => 1])
            ->assertSessionHasErrors('sport');
    }

    public function test_pages_publish_and_link_from_footer(): void
    {
        $this->actingAsAdmin();
        $this->get('/')->assertDontSee(route('pages.show', 'privacy-policy'));

        $this->post(route('admin.pages.store'), ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'content' => "## Your data\n\nWe <script>alert(1)</script> keep it safe.", 'status' => 'published', 'is_indexable' => 1])
            ->assertRedirect();
        $page = $this->get(route('pages.show', 'privacy-policy'))->assertOk()->assertSee('Your data')->assertSee('keep it safe');
        $page->assertDontSee('<script>alert(1)</script>', false);
        $this->get('/')->assertSee(route('pages.show', 'privacy-policy'));

        $this->post(route('admin.pages.store'), ['title' => 'Size Guide', 'slug' => 'size-guide', 'content' => 'Chest | Waist', 'status' => 'published']);
        $this->get('/')->assertSee(route('pages.show', 'size-guide'));

        $draft = Page::create(['title' => 'Hidden', 'slug' => 'hidden', 'status' => 'draft']);
        $this->get(route('pages.show', $draft))->assertNotFound();

        $this->delete(route('admin.pages.destroy', Page::where('slug', 'privacy-policy')->first()))->assertRedirect();
        $this->get(route('pages.show', 'privacy-policy'))->assertNotFound();
    }

    public function test_blog_posts_publish_schedule_and_show_in_menu(): void
    {
        $this->actingAsAdmin();
        $this->get('/')->assertDontSee(route('blog.index'));

        $this->post(route('admin.posts.store'), ['title' => 'How to choose a rugby kit', 'excerpt' => 'Fabric, fit and finish.', 'content' => '## Fabric', 'status' => 'published', 'cover' => UploadedFile::fake()->image('c.jpg'), 'cover_alt' => 'Kit'])
            ->assertRedirect();
        $this->post(route('admin.posts.store'), ['title' => 'Coming soon post', 'status' => 'published', 'published_at' => now()->addDays(3)->format('Y-m-d H:i')]);

        $this->get(route('blog.index'))->assertOk()->assertSee('How to choose a rugby kit')->assertDontSee('Coming soon post');
        $this->get(route('blog.show', 'how-to-choose-a-rugby-kit'))->assertOk()->assertSee('Fabric, fit and finish.')->assertSee('BlogPosting');
        $this->get(route('blog.show', 'coming-soon-post'))->assertNotFound();
        $this->get('/')->assertSee(route('blog.index'));
        $this->assertNotNull(Post::first()->author_id);
    }

    public function test_faqs_crud_reorder_and_faq_page_with_schema(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.faqs.store'), ['question' => 'What is the minimum order?', 'answer' => 'Usually **10** pieces.', 'group' => 'Ordering', 'is_active' => 1])->assertRedirect();
        $this->post(route('admin.faqs.store'), ['question' => 'How long does delivery take?', 'answer' => '3–4 weeks.', 'group' => 'Delivery', 'is_active' => 1]);
        $this->post(route('admin.faqs.store'), ['question' => 'Hidden question?', 'answer' => 'x', 'is_active' => 0]);

        $this->get(route('faq'))->assertOk()->assertSee('What is the minimum order?')->assertSee('<strong>10</strong>', false)
            ->assertSee('FAQPage')->assertDontSee('Hidden question?');
        $this->get('/')->assertSee(route('faq'));

        $ids = Faq::ordered()->pluck('id')->reverse()->values()->all();
        $this->postJson(route('admin.faqs.reorder'), ['ids' => $ids])->assertOk();
        $this->get(route('faq'))->assertSeeInOrder(['How long does delivery take?', 'What is the minimum order?']);
    }

    public function test_global_seo_robots_sitemap_meta_and_redirects(): void
    {
        $this->actingAsAdmin();
        $product = Product::create(['name' => 'Socks', 'slug' => 'socks', 'status' => 'published']);

        $this->put(route('admin.seo.update'), ['meta_title' => 'Well Sports — Teamwear Makers', 'meta_description' => 'Custom kit.', 'title_suffix' => ' | WS', 'allow_indexing' => 1, 'organization_schema' => 1, 'google_verification' => 'abc123', 'robots_extra' => 'Disallow: /tmp'])
            ->assertRedirect();
        $this->get('/')->assertSee('<title>Well Sports — Teamwear Makers</title>', false)->assertSee('abc123')->assertSee('"@type":"Organization"', false);
        $this->get(route('products.show', $product))->assertSee('<title>Socks | WS</title>', false);
        $this->get(route('robots'))->assertOk()->assertSee('Disallow: /admin')->assertSee('Disallow: /tmp')->assertSee('Sitemap: '.route('sitemap'));

        $this->put(route('admin.seo.meta', ['products', $product->id]), ['slug' => 'club-socks', 'meta_title' => 'Club Socks', 'meta_description' => 'Cushioned socks.', 'is_indexable' => 0])
            ->assertSessionHas('success');
        $this->get('/products/club-socks')->assertSee('<title>Club Socks</title>', false)->assertSee('noindex, nofollow');
        $this->get('/products/socks')->assertRedirect('/products/club-socks');
        $this->get(route('sitemap'))->assertDontSee('club-socks');

        $this->post(route('admin.redirects.store'), ['from_path' => 'https://example.com/old-catalogue', 'to_path' => 'products', 'status_code' => 301])->assertSessionHas('success');
        $this->get('/old-catalogue')->assertRedirect('/products');
        $this->post(route('admin.redirects.store'), ['from_path' => '/admin/x', 'to_path' => '/'])->assertSessionHasErrors('from_path');
        $this->get(route('admin.redirects.index'))->assertSee('/old-catalogue');

        $this->put(route('admin.seo.update'), ['meta_title' => 'x', 'meta_description' => 'y', 'allow_indexing' => 0]);
        $this->get(route('robots'))->assertSee('Disallow: /');
        $this->get('/')->assertSee('noindex, nofollow');
    }

    public function test_settings_update_frontend_contact_social_and_catalogue(): void
    {
        $this->actingAsAdmin();
        $product = Product::create(['name' => 'Cap', 'slug' => 'cap', 'status' => 'published', 'price' => 9.5]);

        $this->put(route('admin.settings.update', 'contact'), ['phone' => '+44 20 7946 0000', 'email' => 'sales@wellsports.co.uk', 'address_line_1' => '1 High St', 'address_line_2' => 'London', 'website' => 'https://www.wellsports.co.uk'])
            ->assertRedirect(route('admin.settings.edit', 'contact'));
        $this->get('/')->assertSee('+44 20 7946 0000')->assertSee('tel:+442079460000')->assertSee('https://wa.me/442079460000')->assertSee('1 High St');

        $this->put(route('admin.settings.update', 'general'), ['name' => 'Well Sports', 'legal_entity' => 'WELLSPORTSWEAR LTD', 'topbar_tagline' => 'Kit that wins.', 'footer_tagline' => 'UK teamwear.', 'copyright' => '© 2027 WELLSPORTSWEAR LTD']);
        $this->get('/')->assertSee('Kit that wins.')->assertSee('© 2027 WELLSPORTSWEAR LTD');

        $this->put(route('admin.settings.update', 'social'), ['instagram' => 'https://instagram.com/wellsports', 'facebook' => 'not-a-url'])->assertSessionHasErrors('facebook');
        $this->put(route('admin.settings.update', 'social'), ['instagram' => 'https://instagram.com/wellsports']);
        $this->get('/')->assertSee('https://instagram.com/wellsports');

        $this->get(route('products.show', $product))->assertSee('£9.50');
        $this->put(route('admin.settings.update', 'catalogue'), ['currency' => '€', 'currency_code' => 'eur', 'products_per_page' => 12, 'show_prices' => 0]);
        $this->get(route('products.show', $product))->assertDontSee('€9.50')->assertDontSee('£9.50');

        $this->put(route('admin.settings.update', 'email'), ['mailer' => 'smtp', 'from_address' => 'x@y.co', 'from_name' => 'WS'])->assertSessionHasErrors(['host', 'port']);
        $this->put(route('admin.settings.update', 'email'), ['mailer' => 'log', 'from_address' => 'noreply@wellsports.co.uk', 'from_name' => 'Well Sports', 'notify_email' => 'team@wellsports.co.uk', 'notify_on_inquiry' => 1, 'password' => 'smtp-secret'])
            ->assertSessionHas('success');
        $stored = \App\Models\Setting::where('key', 'mail.password')->value('value');
        $this->assertStringNotContainsString('smtp-secret', $stored);
        $this->assertSame('smtp-secret', \App\Support\Settings::get('mail.password'));
        $this->post(route('admin.settings.test-email'), ['to' => 'me@x.co'])->assertSessionHas('success');
    }

    public function test_staff_roles_and_activity_management(): void
    {
        $me = $this->actingAsAdmin();
        $salesRole = \App\Models\Role::where('slug', 'sales')->first();

        $this->post(route('admin.users.store'), ['name' => 'Sara', 'email' => 'sara@wellsports.co.uk', 'role_id' => $salesRole->id, 'password' => 'weak', 'password_confirmation' => 'weak'])->assertSessionHasErrors('password');
        $this->post(route('admin.users.store'), ['name' => 'Sara', 'email' => 'Sara@wellsports.co.uk', 'role_id' => $salesRole->id, 'password' => 'Strong123', 'password_confirmation' => 'Strong123', 'is_active' => 1])
            ->assertRedirect(route('admin.users.index'));
        $sara = \App\Models\User::where('email', 'sara@wellsports.co.uk')->firstOrFail();
        $this->assertTrue($sara->hasPermission('inquiries.manage'));
        $this->assertFalse($sara->hasPermission('products.manage'));

        // Self-protection and last-super-admin protection
        $this->delete(route('admin.users.destroy', $me))->assertSessionHas('error');
        $this->put(route('admin.users.update', $me), ['name' => $me->name, 'email' => $me->email, 'role_id' => $salesRole->id, 'is_active' => 1])->assertSessionHas('error');

        // Roles
        $this->post(route('admin.roles.store'), ['name' => 'Warehouse', 'permissions' => ['dashboard.view', 'inquiries.manage']])->assertRedirect(route('admin.roles.index'));
        $role = \App\Models\Role::where('name', 'Warehouse')->first();
        $this->post(route('admin.roles.store'), ['name' => 'Bad', 'permissions' => ['nuke.everything']])->assertSessionHasErrors('permissions.0');
        $this->put(route('admin.users.update', $sara), ['name' => 'Sara', 'email' => 'sara@wellsports.co.uk', 'role_id' => $role->id, 'is_active' => 1])->assertRedirect();
        $this->delete(route('admin.roles.destroy', $role))->assertSessionHas('error');
        $this->delete(route('admin.roles.destroy', $salesRole))->assertSessionHas('error');

        $this->delete(route('admin.users.destroy', $sara))->assertRedirect(route('admin.users.index'));
        $this->delete(route('admin.roles.destroy', $role))->assertSessionHas('success');

        $this->get(route('admin.activity.index'))->assertOk()->assertSee('Created staff account sara@wellsports.co.uk');
        $this->get(route('admin.activity.index', ['module' => 'role']))->assertOk()->assertSee('Created role');

        // Profile & password
        $this->put(route('admin.profile.password'), ['current_password' => 'wrong', 'password' => 'NewPass123', 'password_confirmation' => 'NewPass123'])->assertSessionHasErrors('current_password');
        $this->put(route('admin.profile.password'), ['current_password' => 'password', 'password' => 'NewPass123', 'password_confirmation' => 'NewPass123'])->assertSessionHas('success');
    }
}
