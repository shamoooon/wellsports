<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;

class AuthAndAccessTest extends AdminTestCase
{
    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/products')->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk()->assertSee('Welcome back');
    }

    public function test_admin_can_sign_in_and_out_and_it_is_logged(): void
    {
        $user = $this->admin('super-admin', ['email' => 'boss@wellsports.co.uk', 'password' => 'Secret123']);

        $this->post(route('admin.login.store'), ['email' => 'BOSS@wellsports.co.uk', 'password' => 'Secret123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.login', 'user_id' => $user->id]);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected_and_logged(): void
    {
        $this->admin('super-admin', ['email' => 'a@b.co', 'password' => 'Secret123']);

        $this->from(route('admin.login'))->post(route('admin.login.store'), ['email' => 'a@b.co', 'password' => 'nope'])
            ->assertRedirect(route('admin.login'))->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertTrue(ActivityLog::where('action', 'auth.login_failed')->exists());
    }

    public function test_inactive_or_roleless_users_cannot_sign_in(): void
    {
        $this->admin('super-admin', ['email' => 'off@b.co', 'password' => 'Secret123', 'is_active' => false]);
        User::factory()->create(['email' => 'norole@b.co', 'password' => 'Secret123']);

        $this->post(route('admin.login.store'), ['email' => 'off@b.co', 'password' => 'Secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post(route('admin.login.store'), ['email' => 'norole@b.co', 'password' => 'Secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_deactivated_user_is_signed_out_on_next_request(): void
    {
        $user = $this->actingAsAdmin();
        $user->update(['is_active' => false]);

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $this->admin('super-admin', ['email' => 'rl@b.co', 'password' => 'Secret123']);
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.store'), ['email' => 'rl@b.co', 'password' => 'wrong']);
        }
        $this->post(route('admin.login.store'), ['email' => 'rl@b.co', 'password' => 'Secret123'])->assertStatus(429);
    }

    public function test_permissions_restrict_modules_per_role(): void
    {
        $this->actingAsAdmin('sales');

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Inquiries &amp; RFQs', false)->assertDontSee('Staff accounts');
        $this->get(route('admin.inquiries.index'))->assertOk();
        $this->get(route('admin.customers.index'))->assertOk();
        $this->get(route('admin.products.index'))->assertForbidden();
        $this->get(route('admin.settings.edit'))->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.seo.index'))->assertForbidden();
    }

    public function test_custom_role_permissions_are_enforced(): void
    {
        $role = Role::create(['name' => 'SEO only', 'slug' => 'seo-only', 'permissions' => ['dashboard.view', 'seo.manage']]);
        $this->actingAs(User::factory()->create(['role_id' => $role->id]));

        $this->get(route('admin.seo.index'))->assertOk();
        $this->get(route('admin.banners.index'))->assertForbidden();
    }

    public function test_every_admin_screen_renders_for_a_super_admin(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->actingAsAdmin();

        $routes = [
            'admin.dashboard', 'admin.products.index', 'admin.products.create', 'admin.categories.index', 'admin.categories.create',
            'admin.sports.index', 'admin.sports.create', 'admin.media.index', 'admin.inquiries.index', 'admin.customers.index',
            'admin.banners.index', 'admin.banners.create', 'admin.sections.index', 'admin.pages.index', 'admin.pages.create',
            'admin.posts.index', 'admin.posts.create', 'admin.faqs.index', 'admin.faqs.create', 'admin.seo.index', 'admin.redirects.index',
            'admin.users.index', 'admin.users.create', 'admin.roles.index', 'admin.roles.create', 'admin.activity.index',
            'admin.settings.edit', 'admin.profile.edit',
        ];
        foreach ($routes as $name) {
            $this->get(route($name))->assertOk();
        }
        foreach (array_keys(\App\Http\Controllers\Admin\SettingController::GROUPS) as $group) {
            $this->get(route('admin.settings.edit', $group))->assertOk();
        }
        foreach (array_keys(\App\Http\Controllers\Admin\SectionController::schema()) as $section) {
            $this->get(route('admin.sections.edit', $section))->assertOk();
        }
        foreach (array_keys(\App\Http\Controllers\Admin\SeoController::TYPES) as $type) {
            $this->get(route('admin.seo.index', ['type' => $type]))->assertOk();
        }
        $product = \App\Models\Product::first();
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee($product->name);
        $this->get(route('admin.categories.edit', $product->category))->assertOk();
        $this->get(route('admin.sports.edit', \App\Models\SportCategory::first()))->assertOk();
        $this->get(route('admin.banners.edit', \App\Models\Banner::first()))->assertOk();
        $this->get(route('admin.search', ['q' => 'rash']))->assertOk()->assertSee('Custom Rashguards');
    }

    public function test_admin_create_command_creates_a_super_admin(): void
    {
        $this->artisan('admin:create', ['--name' => 'Owner', '--email' => 'owner@wellsports.co.uk', '--password' => 'Password123'])
            ->assertSuccessful();

        $user = User::where('email', 'owner@wellsports.co.uk')->first();
        $this->assertTrue($user->isSuperAdmin());
    }
}
