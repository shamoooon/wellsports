<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\SportCategory;
use Database\Seeders\CatalogueSeeder;
use Database\Seeders\CategoryCoverSeeder;
use Database\Seeders\ProductRangeSeeder;
use Database\Seeders\SportCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WellSportsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_all_well_sports_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Well Sports | Custom Teamwear for UK Teams');
        $response->assertSee('Custom Sportswear Across the UK');
        $response->assertSeeInOrder(['Overview', 'Collection', 'Our Story', "Let's Connect"]);
        $response->assertSeeInOrder(['Sports clubs', 'Wholesalers', 'Schools &amp; colleges', 'Universities', 'Team shops', 'Events &amp; groups'], false);
        $response->assertSee('Soccer Uniforms');
        $response->assertSee('Basketball Kits');
        $response->assertSee('Cricket Uniforms');
        $response->assertSee('Rugby Uniforms');
        $response->assertSee('images/sports/soccer.jpg');
        $response->assertSee('images/sports/basketball.jpg');
        $response->assertSee('images/sports/cricket.jpg');
        $response->assertSee('images/sports/rugby.jpg');
        $response->assertDontSee('Hero photo · client to supply');
        $response->assertSee('Find your sport');
        $response->assertSeeInOrder(['Soccer', 'Basketball', 'Cricket', 'Rugby', 'Netball', 'Cheerleading']);
        $response->assertSee('Basketball');
        $response->assertSee('Cheerleading');
        $response->assertSee('Team uniforms');
        $response->assertSee('images/team-uniforms-band.jpg');
        $response->assertDontSee('Kit flat-lay photo · client to supply');
        $response->assertSee('Design your team kit');
        $response->assertDontSee('Create your teamwear');
        $response->assertSee('Sectors we serve');
        $response->assertSee('Explore wholesale');
        $response->assertSee('images/sectors/sports-clubs.jpg');
        $response->assertSee('images/sectors/wholesalers.jpg');
        $response->assertSee('images/sectors/events.jpg');
        $response->assertDontSee('Full team packs');
        $response->assertSee('Built for the team. Ready for the game');
        $response->assertSee('From first enquiry');
        $response->assertSee('Beyond');
        $response->assertSee('Rashguards');
        $response->assertSee('images/products/rashguards.jpg');
        $response->assertSee('images/products/polo-shirts.jpg');
        $response->assertSee('images/products/sports-socks.jpg');
        $response->assertSee('Inside Well Sports');
        $response->assertDontSee('will be added here');
        $response->assertSee('mailto:business@wellsports.co.uk', false);
        $response->assertDontSee('info@wellsports.co.uk', false);
        $response->assertSee('Chat with Well Sports');
        $response->assertSee('Open WhatsApp');
        $response->assertSee('images/factory/cutting-table.jpg');
        $response->assertSee('images/factory/embroidery.jpg');
        $response->assertSee('images/factory/stitching.jpg');
        $response->assertSee('A better fit starts here');
        $response->assertSee('Size guide');
        $response->assertDontSee('Size guides');
        $response->assertDontSee('size guides');
        $response->assertSee('Let’s make your');
        $response->assertSee('We reply within 24 hours.');
        $response->assertDontSee('one working day');
        $response->assertSee('Single product');
        $response->assertSee('$35');
        $response->assertSee('$55');
        $response->assertSee('Complete uniform');
        $response->assertSee('$59');
        $response->assertSee('$79');
        $response->assertSee('WELLSPORTSWEAR LTD');
        $response->assertSee('images/well-sports-logo-white.png');
        $response->assertSee('+44 7888 631022');
        $response->assertDontSee('Sialkot');
        $response->assertDontSee('Pakistan');
        $response->assertDontSee('manufacturer');
        $response->assertDontSee('Manufactured');
    }

    public function test_homepage_renders_seeded_sport_category_banners_dynamically(): void
    {
        $this->seed(SportCategorySeeder::class);

        $this->assertDatabaseCount('sport_categories', 6);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSeeInOrder([
            'images/sports/soccer.jpg',
            'images/sports/basketball.jpg',
            'images/sports/cricket.jpg',
            'images/sports/rugby.jpg',
            'images/sports/netball.jpg',
            'images/sports/cheerleading.jpg',
        ]);

        // Verify database changes dynamically drive the rendered cards
        SportCategory::where('slug', 'soccer')->update([
            'image_path' => 'images/sports/custom-soccer.jpg',
        ]);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('images/sports/custom-soccer.jpg');
    }

    public function test_enquiry_submission_requires_valid_fields_and_consent(): void
    {
        $response = $this->from(route('home'))
            ->post(route('enquiry.store'), []);

        $response->assertRedirect(route('home').'#enquiry');
        $response->assertSessionHasErrors([
            'name',
            'email',
            'club',
            'sport',
            'quantity',
            'shipping_option',
            'details',
            'consent',
        ]);
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_enquiry_submission_persists_record_and_artwork(): void
    {
        Storage::fake('local');

        $file = UploadedFile::fake()->create('club-crest.pdf', 120, 'application/pdf');

        $response = $this->from(route('home'))
            ->post(route('enquiry.store'), [
                'name' => 'Alex Taylor',
                'email' => 'alex@hillingdonfc.co.uk',
                'club' => 'Hillingdon FC',
                'sport' => 'Soccer',
                'quantity' => '45',
                'shipping_option' => 'complete_uniform',
                'details' => 'Red and white home kit with embroidered crest.',
                'artwork' => [$file, UploadedFile::fake()->image('badge.png'), UploadedFile::fake()->create('notes.php', 1)],
                'consent' => '1',
            ]);

        $response->assertRedirect(route('home').'#enquiry');
        $response->assertSessionHas('enquiry_submitted', 'Thank you — your enquiry has been received. We reply within 24 hours.');

        $this->assertDatabaseHas('enquiries', [
            'name' => 'Alex Taylor',
            'email' => 'alex@hillingdonfc.co.uk',
            'club' => 'Hillingdon FC',
            'sport' => 'Soccer',
            'quantity' => '45',
            'shipping_option' => 'complete_uniform',
            'shipping_regular_price' => 79,
            'shipping_sale_price' => 59,
            'consent_accepted' => 1,
        ]);

        $enquiry = Enquiry::first();
        $this->assertSame(['club-crest.pdf', 'badge.png', 'notes.php'], array_column($enquiry->kitFiles(), 'name'));
        foreach ($enquiry->kitFiles() as $stored) {
            Storage::disk('local')->assertExists($stored['path']);
        }
    }

    public function test_single_product_shipping_persists_sale_and_regular_prices(): void
    {
        $response = $this->from(route('home'))
            ->post(route('enquiry.store'), [
                'name' => 'Sam Lee',
                'email' => 'sam@example.co.uk',
                'club' => 'Northside Basketball',
                'sport' => 'Basketball',
                'quantity' => '1',
                'shipping_option' => 'single_product',
                'details' => 'Single sample jersey.',
                'consent' => '1',
            ]);

        $response->assertRedirect(route('home').'#enquiry');
        $response->assertSessionHas('enquiry_submitted');

        $this->assertDatabaseHas('enquiries', [
            'email' => 'sam@example.co.uk',
            'shipping_option' => 'single_product',
            'shipping_regular_price' => 55,
            'shipping_sale_price' => 35,
        ]);
    }

    public function test_collection_page_and_product_pages_use_the_seeded_catalogue_images(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class, ProductRangeSeeder::class]);

        $response = $this->get(route('collection'));

        $response->assertStatus(200);
        $response->assertSee('Find your');
        $response->assertSee('Shop &amp; Filter', false);
        $response->assertSee('Soccer Uniform');
        $response->assertSee('Basketball Uniform');
        $response->assertSee('Make your team stand out');
        $response->assertDontSee('Custom Rashguards');

        $products = Product::published()->with('images')->get();
        $this->assertCount(19, $products);

        foreach ($products as $product) {
            $this->assertSame(1, $product->images->where('is_primary', true)->count(), $product->slug);
            $response->assertSee($product->url)->assertSee($product->image_url);

            $page = $this->get($product->url)->assertOk()->assertSee('501+')->assertSee('Exclusive price');
            foreach ($product->images as $image) {
                $this->assertFileExists(public_path($image->path));
                $this->assertSame('image/jpeg', getimagesize(public_path($image->path))['mime']);
                $page->assertSee($image->url);
            }
        }

        $singlet = $products->firstWhere('slug', 'singlet');
        $shirt = $products->firstWhere('slug', 'training-shirts');
        $this->assertSame('images/products/singlet/1.jpg', $singlet->images->first()->path);
        $this->assertSame('images/products/training-shirts.jpg', $shirt->images->first()->path);
    }

    public function test_product_range_reseeding_keeps_existing_images_and_an_admin_selected_cover(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class, ProductRangeSeeder::class]);

        $product = Product::where('slug', 'soccer-uniform')->firstOrFail();
        $bundledIds = $product->images()->pluck('id')->sort()->values()->all();
        $product->images()->update(['is_primary' => false]);
        $cover = $product->images()->create(['path' => 'products/uploaded-cover.jpg', 'is_primary' => true]);

        $this->seed(ProductRangeSeeder::class);

        $this->assertSame($cover->id, $product->primaryImage()->firstOrFail()->id);
        $this->assertSame($bundledIds, $product->images()->whereKeyNot($cover->id)->pluck('id')->sort()->values()->all());
        $this->assertSame(1, $product->images()->where('is_primary', true)->count());
    }

    public function test_category_covers_replace_bundled_defaults_and_preserve_admin_uploads(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class, ProductRangeSeeder::class]);
        $customCover = 'categories/custom-teamwear.jpg';
        Category::where('slug', 'rashguards')->update([
            'image_path' => $customCover,
            'image_alt' => 'Uploaded rashguard cover',
        ]);

        $this->seed(CategoryCoverSeeder::class);
        $this->seed(CategoryCoverSeeder::class);

        $this->assertDatabaseHas('categories', [
            'slug' => 'rashguards',
            'image_path' => $customCover,
            'image_alt' => 'Uploaded rashguard cover',
        ]);

        $categories = Category::where('slug', '!=', 'rashguards')->get();
        $this->assertCount(10, $categories);

        foreach ($categories as $category) {
            $this->assertSame("images/categories/{$category->slug}.webp", $category->image_path);
            $this->assertFileExists(public_path($category->image_path));
            $this->get($category->url)->assertOk()->assertSee($category->image_url)->assertSee($category->image_alt);
        }
    }

    public function test_our_story_pages_render_properly(): void
    {
        $this->get(route('how-we-work'))
            ->assertStatus(200)
            ->assertSee('Built for')
            ->assertSee('Share Your Brief')
            ->assertSee('Wholesalers');

        $this->get(route('inside-well-sports'))
            ->assertStatus(200)
            ->assertSee('Behind')
            ->assertSee('images/factory/cutting-table.jpg')
            ->assertSee('Built for the game');
    }

    public function test_lets_connect_pages_render_properly(): void
    {
        $this->get(route('request-a-sample'))
            ->assertStatus(200)
            ->assertSee('Your team,')
            ->assertSee('Order type')
            ->assertSee('+44 7888 631022');

        $this->get(route('size-guide'))
            ->assertStatus(200)
            ->assertSee('TEAMWEAR')
            ->assertSee('Garment Specifications')
            ->assertSee('Youth &amp; Junior', false);
    }

    public function test_navigation_links_reach_the_contact_pages_and_each_sector_from_other_pages(): void
    {
        $home = $this->get(route('home'))->assertOk();
        $collection = $this->get(route('collection'))->assertOk();
        $collection->assertSee('aria-controls="site-navigation"', false)
            ->assertSee('href="'.route('request-a-sample').'"', false)
            ->assertSee('href="/size-guide"', false)
            ->assertSee('href="'.route('kit-builder').'"', false)
            ->assertSee('<a class="lg" href="'.route('home').'"><img', false);

        foreach (['sports-clubs', 'wholesalers', 'schools-colleges', 'universities', 'team-shops', 'events-groups'] as $slug) {
            $anchor = 'sector-'.$slug;
            $home->assertSee('id="'.$anchor.'"', false)->assertSee('href="#'.$anchor.'"', false);
            $collection->assertSee('href="'.route('home').'#'.$anchor.'"', false);
        }
    }

    public function test_collection_navigation_opens_each_sports_products_and_the_category_index(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class, ProductRangeSeeder::class]);
        $collection = $this->get(route('collection'))->assertOk();
        $collection->assertSee('aria-label="Browse Collection by sport"', false)
            ->assertSee('href="'.route('products.index').'#catalogue-categories"', false);

        foreach (['soccer', 'basketball', 'cricket', 'rugby', 'netball', 'cheerleading'] as $slug) {
            $url = route('sports.show', $slug);
            $collection->assertSee('href="'.$url.'"', false);
            $this->get($url)->assertOk()->assertSee(route('products.show', $slug.'-uniform'));
        }

        $this->get(route('products.index'))->assertOk()
            ->assertSee('id="catalogue-categories"', false)
            ->assertSee(route('categories.show', 'team-uniforms'));

        SportCategory::where('slug', 'cricket')->update(['is_active' => false]);
        $this->get(route('collection'))->assertOk()->assertDontSee(route('sports.show', 'cricket'));
    }

    public function test_header_search_finds_products_from_any_page(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class, ProductRangeSeeder::class]);

        $this->get(route('size-guide'))->assertOk()
            ->assertSee('data-header-search', false)
            ->assertSee('action="'.route('products.index').'"', false);

        $body = $this->pageBody($this->get(route('products.index', ['q' => 'cricket']))->assertOk());
        $this->assertStringContainsString(route('products.show', 'cricket-uniform'), $body);
        $this->assertStringNotContainsString(route('products.show', 'rugby-uniform'), $body);
    }

    public function test_product_page_shows_quantity_tiers_and_neighbouring_products(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class, ProductRangeSeeder::class]);
        $product = Product::where('slug', 'cricket-uniform')->firstOrFail();
        $siblings = Product::published()->ordered()->orderBy('id')->where('category_id', $product->category_id)->pluck('slug')->all();
        $this->assertGreaterThan(1, count($siblings));

        $this->get(route('products.show', $siblings[0]))->assertOk()
            ->assertSee('data-qty', false)
            ->assertSee('unit price, excluding shipping')
            ->assertSee('Prices shown are unit prices and do not include shipping.')
            ->assertDontSee('per piece')
            ->assertDontSee('rel="prev"', false)
            ->assertSee('href="'.route('products.show', $siblings[1]).'" rel="next"', false);

        $this->get(route('products.show', end($siblings)))->assertOk()
            ->assertSee('rel="prev"', false)
            ->assertDontSee('rel="next"', false);
    }

    public function test_client_story_replaces_the_default_how_we_work_content(): void
    {
        config(['wellsports.sections.story' => ['title' => 'Where we began', 'body' => "First paragraph.\n\n## Today"]]);

        $this->get(route('our-story'))->assertOk()
            ->assertSee('Where we began')
            ->assertSee('<p>First paragraph.</p>', false)
            ->assertSee('<h2>Today</h2>', false)
            ->assertDontSee('Share Your Brief');
    }

    public function test_homepage_shows_real_products_with_featured_products_first(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class, ProductRangeSeeder::class]);
        Product::where('slug', 'rugby-uniform')->update(['is_featured' => true]);

        $response = $this->get(route('home'))->assertOk()->assertSee('Explore all products');
        $products = $response->viewData('products');

        $this->assertCount(8, $products);
        $this->assertCount(8, $products->pluck('id')->unique());
        $this->assertSame('rugby-uniform', $products->first()->slug);
        foreach ($products as $product) {
            $response->assertSee('href="'.$product->url.'"', false)->assertSee($product->image_url);
        }
    }

    public function test_collection_menu_nests_sports_categories_and_published_products(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class, ProductRangeSeeder::class]);
        Product::where('slug', 'rugby-uniform')->update(['status' => 'draft']);

        $response = $this->get(route('faq'))->assertOk()->assertSee('data-mega', false)->assertSee(route('kit-builder'));
        $menu = \App\Support\CollectionMenu::build(SportCategory::ordered()->get());

        $soccer = collect($menu['sports'])->firstWhere('label', 'Soccer');
        $football = collect($soccer['children'])->firstWhere('label', 'Football kit');
        $this->assertSame(['Soccer Jersey', 'Football Shorts'], array_column($football['children'], 'label'));
        $this->get($football['url'])->assertOk()->assertViewHas('products', fn ($products) => $products->total() === 2);

        $this->assertSame([], collect($menu['sports'])->firstWhere('label', 'Rugby')['children']);
        $this->assertStringNotContainsString('rugby-uniform', $response->getContent());
        foreach ($menu['categories'] as $category) {
            $this->assertNotEmpty($category['children']);
        }
    }

    public function test_header_button_opens_the_kit_builder_or_the_enquiry_form_when_it_is_off(): void
    {
        $this->get(route('size-guide'))->assertOk()
            ->assertSee('<a class="btn sm" href="'.route('kit-builder').'">Design Your Kit', false);

        config(['wellsports.kit_builder.enabled' => false]);
        $this->get(route('size-guide'))->assertOk()
            ->assertSee('<a class="btn sm" href="'.route('home').'#enquiry">Request a quote', false);
    }

    public function test_pages_link_a_favicon_and_an_uploaded_one_takes_over(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('images/favicon-96.png');
        $this->get(route('admin.login'))->assertOk()->assertSee('images/favicon-96.png');
        foreach (['favicon.ico', 'images/favicon-96.png', 'images/favicon-192.png', 'images/apple-touch-icon.png'] as $file) {
            $this->assertNotFalse(getimagesize(public_path($file)), $file);
        }

        config(['wellsports.brand.favicon' => 'settings/custom.png']);
        $this->get(route('home'))->assertSee('storage/settings/custom.png')->assertDontSee('images/favicon-96.png');
    }

    public function test_kit_builder_offers_every_product_once(): void
    {
        $this->seed();

        $this->assertSame(19, \App\Models\KitOption::active()->count());
        $this->get(route('kit-builder'))->assertOk()->assertSee('Tank Top')->assertSee('Netball Uniform')->assertDontSee('£');
    }
}
