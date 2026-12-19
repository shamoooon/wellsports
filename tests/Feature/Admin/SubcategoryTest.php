<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;

class SubcategoryTest extends AdminTestCase
{
    public function test_subcategory_is_created_listed_and_browsable(): void
    {
        $this->actingAsAdmin();
        $tops = $this->category('Tops', ['show_on_home' => true, 'sort_order' => 1]);

        $this->get(route('admin.categories.create', ['parent' => $tops->id]))->assertOk()
            ->assertSee('<option value="'.$tops->id.'" selected>', false);
        $this->post(route('admin.categories.store'), ['name' => 'Zip Hoodies', 'parent_id' => $tops->id, 'is_active' => 1, 'show_on_home' => 1, 'is_indexable' => 1])
            ->assertSessionHasNoErrors();

        $sub = Category::where('slug', 'zip-hoodies')->firstOrFail();
        $this->assertSame($tops->id, $sub->parent_id);
        $this->assertSame(1, $sub->sort_order);
        $this->assertFalse($sub->show_on_home);

        $this->product('Plain Top', $tops);
        $product = $this->product('Club Zip', $sub);

        $this->get('/')->assertSee(route('categories.show', $tops))->assertDontSee(route('categories.show', $sub));
        $this->get(route('categories.show', $tops))->assertOk()->assertSee('Club Zip')->assertSee('Plain Top')
            ->assertSee(route('categories.show', $sub))->assertSee('Tops <span>2</span>', false);
        $this->get(route('categories.show', $sub))->assertOk()->assertSee('Club Zip')->assertDontSee('Plain Top');
        $this->get(route('products.index', ['category' => 'tops']))->assertOk()->assertSee('Club Zip');
        $this->get(route('products.show', $product))->assertOk()
            ->assertSeeInOrder([route('categories.show', $tops), route('categories.show', $sub)]);
        $this->get(route('sitemap'))->assertSee(route('categories.show', $sub));

        $this->get(route('admin.categories.index'))->assertOk()->assertSeeInOrder(['Tops', 'Zip Hoodies']);
        $this->get(route('admin.categories.index', ['q' => 'zip']))->assertOk()->assertSee('In Tops');
        $this->get(route('admin.categories.edit', $sub))->assertOk();
        $this->get(route('admin.products.index', ['category' => $tops->id]))->assertOk()
            ->assertSee('Club Zip')->assertSee('Tops › Zip Hoodies');
        $this->get(route('admin.products.index', ['category' => $sub->id]))->assertOk()->assertDontSee('Plain Top');
    }

    public function test_hiding_a_parent_hides_its_subcategories_and_their_products(): void
    {
        $parent = $this->category('Tops', ['is_active' => false]);
        $sub = $this->category('Zips', ['parent_id' => $parent->id]);
        $product = $this->product('Club Zip', $sub);

        $this->get(route('categories.show', $sub))->assertNotFound();
        $this->get(route('products.show', $product))->assertNotFound();
        $this->get(route('products.index'))->assertOk()->assertDontSee('Club Zip');
        $this->get(route('sitemap'))->assertDontSee(route('categories.show', $sub))->assertDontSee(route('products.show', $product));

        $parent->update(['is_active' => true]);
        $this->get(route('categories.show', $sub))->assertOk()->assertSee('Club Zip');

        // Hiding only the subcategory keeps its products off the parent page too.
        $sub->update(['is_active' => false]);
        $this->get(route('categories.show', $parent))->assertOk()->assertDontSee('Club Zip')->assertDontSee('Zips');
    }

    public function test_categories_cannot_nest_deeper_than_one_level(): void
    {
        $this->actingAsAdmin();
        $parent = $this->category('Tops');
        $sub = $this->category('Zips', ['parent_id' => $parent->id, 'sort_order' => 4]);
        $other = $this->category('Bags');

        $this->post(route('admin.categories.store'), ['name' => 'Deep', 'parent_id' => $sub->id])->assertSessionHasErrors('parent_id');
        $this->post(route('admin.categories.store'), ['name' => 'Ghost', 'parent_id' => 9999])->assertSessionHasErrors('parent_id');
        $this->put(route('admin.categories.update', $other), ['name' => 'Bags', 'parent_id' => $other->id])->assertSessionHasErrors('parent_id');
        $this->put(route('admin.categories.update', $parent), ['name' => 'Tops', 'parent_id' => $other->id])->assertSessionHasErrors('parent_id');

        // A category without children can move, and goes last among its new siblings.
        $this->put(route('admin.categories.update', $other), ['name' => 'Bags', 'slug' => 'bags', 'parent_id' => $parent->id, 'is_active' => 1])
            ->assertSessionHasNoErrors();
        $this->assertSame([$parent->id, 5], [$other->fresh()->parent_id, $other->fresh()->sort_order]);
    }

    public function test_deleting_categories_keeps_products_and_subcategories(): void
    {
        $this->actingAsAdmin();
        $parent = $this->category('Tops');
        $zips = $this->category('Zips', ['parent_id' => $parent->id]);
        $polos = $this->category('Polos', ['parent_id' => $parent->id]);
        $product = $this->product('Club Zip', $zips);

        $this->delete(route('admin.categories.destroy', $zips))->assertRedirect();
        $this->assertSame($parent->id, $product->fresh()->category_id);

        $this->delete(route('admin.categories.destroy', $parent))->assertRedirect();
        $this->assertNull($product->fresh()->category_id);
        $this->assertNull($polos->fresh()->parent_id);
    }

    private function category(string $name, array $attributes = []): Category
    {
        return Category::create($attributes + ['name' => $name, 'slug' => strtolower($name), 'is_active' => true]);
    }

    private function product(string $name, Category $category): Product
    {
        return Product::create(['name' => $name, 'slug' => str($name)->slug(), 'status' => 'published', 'category_id' => $category->id]);
    }
}
