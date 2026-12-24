<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SportCategory;
use Database\Seeders\CatalogueSeeder;
use Database\Seeders\SportCategorySeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CatalogueTest extends AdminTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_seeded_catalogue_replaces_config_and_drives_homepage_and_category_pages(): void
    {
        $this->seed([SportCategorySeeder::class, CatalogueSeeder::class]);

        $this->assertSame(8, Category::count());
        $this->assertSame(8, Product::published()->count());

        $home = $this->get('/')->assertOk();
        $home->assertSee('images/products/rashguards.jpg');
        $home->assertSee(route('products.show', 'custom-rashguards'));
        $home->assertSee(route('sports.show', 'soccer'));

        $this->get(route('categories.show', 'rashguards'))->assertOk()->assertSee('Rashguards')->assertSee('Custom Rashguards');
        $this->get(route('products.index'))->assertOk()->assertSee('Custom Sports socks');
        $this->get(route('products.show', 'custom-rashguards'))->assertOk()
            ->assertSee('Custom Rashguards')->assertSee('Compression fit')->assertSee('application/ld+json', false);
    }

    public function test_admin_sets_quantity_range_rates(): void
    {
        $this->actingAsAdmin();

        $base = ['name' => 'Rate Jersey', 'status' => 'published', 'price' => '12'];

        $this->post(route('admin.products.store'), $base + ['price_tiers' => [
            ['min_qty' => 51, 'max_qty' => '', 'price' => '8'],
            ['min_qty' => 10, 'max_qty' => 20, 'price' => '10'],
            ['min_qty' => 21, 'max_qty' => 50, 'price' => '9'],
        ]])->assertSessionHasNoErrors();

        $product = Product::where('name', 'Rate Jersey')->firstOrFail();
        $this->assertEquals([
            ['min_qty' => 10, 'max_qty' => 20, 'price' => 10],
            ['min_qty' => 21, 'max_qty' => 50, 'price' => 9],
            ['min_qty' => 51, 'max_qty' => null, 'price' => 8],
        ], $product->price_tiers);
        $this->assertSame(10.0, $product->unitPriceFor(10));
        $this->assertSame(9.0, $product->unitPriceFor(30));
        $this->assertSame(8.0, $product->unitPriceFor(500));
        $this->assertSame(12.0, $product->unitPriceFor(5));

        $this->get(route('products.show', $product))->assertSee('10–20')->assertSee('21–50')->assertSee('51+');

        $this->put(route('admin.products.update', $product), $base + ['price_tiers' => [
            ['min_qty' => 10, 'max_qty' => 50, 'price' => '10'],
            ['min_qty' => 30, 'max_qty' => '', 'price' => '9'],
        ]])->assertSessionHasErrors('price_tiers');

        $this->put(route('admin.products.update', $product), $base + ['price_tiers' => [
            ['min_qty' => 50, 'max_qty' => 10, 'price' => '10'],
        ]])->assertSessionHasErrors('price_tiers.0.max_qty');

        $this->put(route('admin.products.update', $product), $base + ['price_tiers' => [
            ['min_qty' => 10, 'max_qty' => 20, 'price' => ''],
        ]])->assertSessionHasErrors('price_tiers.0.price');
    }

    public function test_admin_creates_product_with_images_and_it_appears_on_frontend(): void
    {
        $this->actingAsAdmin();
        $category = Category::create(['name' => 'Hoodies', 'slug' => 'hoodies', 'is_active' => true, 'show_on_home' => true]);
        $sport = SportCategory::create(['number' => '01', 'slug' => 'rugby', 'name' => 'Rugby', 'is_active' => true]);

        $response = $this->post(route('admin.products.store'), [
            'name' => 'Club Travel Hoodie',
            'sku' => 'WS-HD-01',
            'category_id' => $category->id,
            'sport_category_id' => $sport->id,
            'short_description' => 'Heavyweight fleece hoodie for travel days.',
            'description' => "## Built for the bus\n\n- Embroidered crest\n- Kangaroo pocket",
            'price' => '24.50',
            'price_unit' => 'piece',
            'moq' => 15,
            'lead_time' => '3–4 weeks',
            'status' => 'published',
            'specifications' => [['label' => 'Fabric', 'value' => '320gsm cotton blend'], ['label' => '', 'value' => '']],
            'options' => [['name' => 'Sizes', 'values' => 'S, M, L, XL']],
            'price_tiers' => [['min_qty' => 50, 'price' => '21'], ['min_qty' => 15, 'price' => '24.50']],
            'meta_title' => 'Custom Club Hoodies',
            'meta_description' => 'Custom embroidered hoodies for UK clubs.',
            'is_indexable' => 1,
            'images' => [UploadedFile::fake()->image('hoodie-front.jpg', 800, 800), UploadedFile::fake()->image('hoodie-back.png')],
        ]);

        $product = Product::where('sku', 'WS-HD-01')->firstOrFail();
        $response->assertRedirect(route('admin.products.edit', $product));
        $this->assertSame('club-travel-hoodie', $product->slug);
        $this->assertSame([['min_qty' => 15, 'max_qty' => null, 'price' => 24.5], ['min_qty' => 50, 'max_qty' => null, 'price' => 21]], $product->price_tiers);
        $this->assertCount(1, $product->specifications);
        $this->assertCount(2, $product->images);
        $this->assertTrue($product->images->first()->is_primary);
        Storage::disk('public')->assertExists($product->images->first()->path);
        $this->assertDatabaseHas('activity_logs', ['action' => 'product.created']);

        $page = $this->get(route('products.show', $product))->assertOk();
        $page->assertSee('Club Travel Hoodie')->assertSee('320gsm cotton blend')->assertSee('£24.50')
            ->assertSee('15 pieces')->assertSee('Built for the bus')->assertSee('<title>Custom Club Hoodies</title>', false)
            ->assertSee('storage/'.$product->images->first()->path);

        $this->get(route('categories.show', 'hoodies'))->assertOk()->assertSee('Club Travel Hoodie');
        $this->get(route('sports.show', 'rugby'))->assertOk()->assertSee('Club Travel Hoodie');
        $this->get(route('products.index', ['q' => 'hoodie']))->assertOk()->assertSee('Club Travel Hoodie');
        $this->get(route('sitemap'))->assertOk()->assertSee(route('products.show', $product));
    }

    public function test_product_validation_errors(): void
    {
        $this->actingAsAdmin();
        Product::create(['name' => 'A', 'slug' => 'taken', 'sku' => 'DUP', 'status' => 'draft']);

        $this->post(route('admin.products.store'), ['name' => '', 'status' => 'nope', 'slug' => 'taken', 'sku' => 'DUP', 'price' => '-1', 'schema_markup' => '{bad json', 'images' => [UploadedFile::fake()->create('x.pdf', 10)]])
            ->assertSessionHasErrors(['name', 'status', 'slug', 'sku', 'price', 'schema_markup', 'images.0']);
    }

    public function test_draft_and_scheduled_products_are_hidden_from_the_website(): void
    {
        $draft = Product::create(['name' => 'Secret Kit', 'slug' => 'secret-kit', 'status' => 'draft']);
        $future = Product::create(['name' => 'Future Kit', 'slug' => 'future-kit', 'status' => 'published', 'published_at' => now()->addWeek()]);

        $this->get(route('products.show', $draft))->assertNotFound();
        $this->get(route('products.show', $future))->assertNotFound();
        $this->get(route('products.index'))->assertDontSee('Secret Kit')->assertDontSee('Future Kit');
    }

    public function test_changing_a_slug_creates_a_redirect_and_unpublishing_hides_it(): void
    {
        $this->actingAsAdmin();
        $product = Product::create(['name' => 'Polo', 'slug' => 'polo', 'status' => 'published', 'published_at' => now()]);

        $this->put(route('admin.products.update', $product), ['name' => 'Polo Shirt', 'slug' => 'club-polo', 'status' => 'published'])
            ->assertRedirect(route('admin.products.edit', 'club-polo'));

        $this->assertDatabaseHas('redirects', ['from_path' => '/products/polo', 'to_path' => '/products/club-polo']);
        $this->get('/products/polo')->assertRedirect('/products/club-polo');
        $this->get('/products/club-polo')->assertOk()->assertSee('Polo Shirt');

        $this->put(route('admin.products.update', $product->fresh()), ['name' => 'Polo Shirt', 'slug' => 'club-polo', 'status' => 'draft']);
        $this->get('/products/club-polo')->assertNotFound();
    }

    public function test_bulk_actions_duplicate_and_delete(): void
    {
        $this->actingAsAdmin();
        $a = Product::create(['name' => 'A', 'slug' => 'a', 'status' => 'draft']);
        $b = Product::create(['name' => 'B', 'slug' => 'b', 'status' => 'draft']);

        $this->post(route('admin.products.bulk'), ['action' => 'publish', 'ids' => [$a->id, $b->id]])->assertSessionHas('success');
        $this->assertSame(2, Product::published()->count());

        $this->post(route('admin.products.bulk'), ['action' => 'feature', 'ids' => [$a->id]]);
        $this->assertTrue($a->fresh()->is_featured);

        $this->post(route('admin.products.duplicate', $a))->assertRedirect();
        $copy = Product::where('name', 'A (copy)')->first();
        $this->assertSame('draft', $copy->status);

        $path = UploadedFile::fake()->image('b.jpg')->store('products', 'public');
        $b->images()->create(['path' => $path, 'is_primary' => true]);
        $this->delete(route('admin.products.destroy', $b))->assertRedirect(route('admin.products.index'));
        $this->assertModelMissing($b);
        Storage::disk('public')->assertMissing($path);

        $this->post(route('admin.products.bulk'), ['action' => 'delete', 'ids' => [$a->id, $copy->id]]);
        $this->assertSame(0, Product::count());
    }

    public function test_gallery_management_alt_text_primary_reorder_replace_delete(): void
    {
        $this->actingAsAdmin();
        $product = Product::create(['name' => 'Shorts', 'slug' => 'shorts', 'status' => 'published']);

        $this->post(route('admin.products.images.store', $product), ['images' => [UploadedFile::fake()->image('1.jpg'), UploadedFile::fake()->image('2.jpg'), UploadedFile::fake()->image('3.jpg')]])
            ->assertSessionHas('success');
        [$one, $two, $three] = $product->images()->orderBy('id')->get()->all();
        $this->assertTrue($one->is_primary);

        $this->putJson(route('admin.images.update', $two), ['alt' => 'Navy training shorts, side view'])->assertOk()->assertJson(['ok' => true]);
        $this->assertSame('Navy training shorts, side view', $two->fresh()->alt);

        $this->post(route('admin.images.primary', $three))->assertRedirect();
        $this->assertTrue($three->fresh()->is_primary);
        $this->assertFalse($one->fresh()->is_primary);

        $this->postJson(route('admin.products.images.reorder', $product), ['ids' => [$three->id, $one->id, $two->id]])->assertOk();
        $this->assertSame(1, $three->fresh()->sort_order);
        $this->assertSame(3, $two->fresh()->sort_order);

        $oldPath = $one->path;
        $this->put(route('admin.images.update', $one), ['alt' => 'x', 'file' => UploadedFile::fake()->image('new.jpg')])->assertRedirect();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($one->fresh()->path);

        $this->delete(route('admin.images.destroy', $three))->assertRedirect();
        $this->assertModelMissing($three);
        $this->assertSame(1, $product->images()->where('is_primary', true)->count());

        $this->get(route('admin.media.index', ['filter' => 'missing_alt']))->assertOk();
        $this->get(route('products.show', $product))->assertSee('Navy training shorts, side view');
    }

    public function test_category_crud_reorder_and_frontend_visibility(): void
    {
        $this->actingAsAdmin();
        $this->seed(CatalogueSeeder::class);

        $this->post(route('admin.categories.store'), [
            'name' => 'Match Jerseys', 'tag' => 'Full sublimation', 'description' => 'Fully sublimated match jerseys.',
            'image' => UploadedFile::fake()->image('jersey.jpg'), 'image_alt' => 'Red jersey', 'is_active' => 1, 'show_on_home' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'match-jerseys')->firstOrFail();
        $this->assertSame(9, $category->sort_order);
        Product::create(['name' => 'Elite Jersey', 'slug' => 'elite-jersey', 'category_id' => $category->id, 'status' => 'published', 'sort_order' => 99]);
        $this->get(route('categories.show', $category))->assertSee('storage/'.$category->image_path);
        $this->get(route('categories.show', $category))->assertOk()->assertSee('Fully sublimated match jerseys.');

        // Reorder: new category first
        $ids = Category::ordered()->pluck('id')->all();
        array_unshift($ids, array_pop($ids));
        $this->postJson(route('admin.categories.reorder'), ['ids' => $ids])->assertOk();
        $this->get('/')->assertSeeInOrder([route('products.show', 'elite-jersey'), route('products.show', 'custom-rashguards')]);

        // Hide from the homepage only
        $this->put(route('admin.categories.update', $category), ['name' => 'Match Jerseys', 'slug' => 'match-jerseys', 'is_active' => 1, 'show_on_home' => 0]);
        $body = $this->pageBody($this->get('/')->assertOk());
        $this->assertStringNotContainsString('Match Jerseys', $body);
        $this->assertStringNotContainsString('Elite Jersey', $body);
        $this->get(route('categories.show', $category))->assertOk();

        // Hide completely
        $this->put(route('admin.categories.update', $category), ['name' => 'Match Jerseys', 'slug' => 'match-jerseys', 'is_active' => 0, 'show_on_home' => 1]);
        $this->get(route('categories.show', $category))->assertNotFound();

        $rash = Category::where('slug', 'rashguards')->first();
        $productId = $rash->products()->value('id');
        $this->delete(route('admin.categories.destroy', $rash))->assertRedirect();
        $this->assertNull(Product::find($productId)->category_id);
        $this->get('/')->assertDontSee('route("categories.show", "rashguards")');
    }

    public function test_sport_crud_and_homepage_tiles(): void
    {
        $this->actingAsAdmin();
        $this->seed(SportCategorySeeder::class);

        $this->post(route('admin.sports.store'), ['name' => 'Hockey', 'description' => 'Hockey kit.', 'image' => UploadedFile::fake()->image('hockey.jpg'), 'is_active' => 1])
            ->assertRedirect(route('admin.sports.index'));
        $hockey = SportCategory::where('slug', 'hockey')->firstOrFail();
        $this->assertSame('07', $hockey->number);

        $this->get('/')->assertSeeInOrder(['Cheerleading', 'Hockey'])->assertSee(route('sports.show', 'hockey'));
        $this->get(route('sports.show', 'hockey'))->assertOk()->assertSee('Hockey kit.');

        $this->put(route('admin.sports.update', $hockey), ['name' => 'Hockey', 'slug' => 'hockey', 'href' => '#enquiry', 'is_active' => 0]);
        $this->get('/')->assertDontSee(route('sports.show', 'hockey'));

        $soccer = SportCategory::where('slug', 'soccer')->first();
        $this->delete(route('admin.sports.destroy', $soccer))->assertRedirect();
        $this->assertSame('01', SportCategory::where('slug', 'basketball')->value('number'));
    }
}
