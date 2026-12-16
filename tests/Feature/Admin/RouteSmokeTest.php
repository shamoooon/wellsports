<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\SettingController;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Redirect;
use App\Models\Role;
use App\Models\SportCategory;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;

/**
 * Loads every GET page of the admin panel, with seeded data, to catch views
 * or controllers that crash, and checks that a staff member without a
 * permission is refused rather than shown an error.
 */
class RouteSmokeTest extends AdminTestCase
{
    /** Routes that are not HTML pages of the panel. */
    private const SKIP = ['admin.login', 'admin.inquiries.file', 'admin.inquiries.attachment'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->makeRecords();
    }

    public function test_every_admin_page_renders_for_a_super_admin(): void
    {
        $this->actingAsAdmin();
        $failures = [];

        foreach ($this->adminGetRoutes() as $route) {
            $url = $this->urlFor($route);
            if ($url === null) {
                $failures[] = "{$route->getName()}: no record to bind";

                continue;
            }
            $status = $this->get($url)->baseResponse->getStatusCode();
            if (! in_array($status, [200, 302], true)) {
                $failures[] = "{$route->getName()} ({$url}): HTTP {$status}";
            }
        }

        $this->assertSame([], $failures, implode("\n", $failures));
    }

    public function test_every_homepage_section_and_settings_group_renders(): void
    {
        $this->actingAsAdmin();

        foreach (array_keys(SectionController::schema()) as $section) {
            $this->get(route('admin.sections.edit', $section))->assertOk();
        }
        foreach (array_keys(SettingController::GROUPS) as $group) {
            $this->get(route('admin.settings.edit', $group))->assertOk();
        }
    }

    public function test_a_viewer_without_permissions_is_refused_not_crashed(): void
    {
        $role = Role::create(['name' => 'Nobody', 'slug' => 'nobody', 'permissions' => []]);
        $this->actingAs(User::factory()->create(['role_id' => $role->id, 'is_active' => true]));
        $open = ['admin.dashboard', 'admin.search', 'admin.profile.edit'];
        $failures = [];

        foreach ($this->adminGetRoutes() as $route) {
            $url = $this->urlFor($route);
            $status = $this->get($url)->baseResponse->getStatusCode();
            $expected = in_array($route->getName(), $open, true) ? 200 : 403;
            if ($status !== $expected) {
                $failures[] = "{$route->getName()}: expected {$expected}, got {$status}";
            }
        }

        $this->assertSame([], $failures, implode("\n", $failures));
    }

    /** @return array<Route> */
    private function adminGetRoutes(): array
    {
        return array_filter(RouteFacade::getRoutes()->getRoutes(), fn (Route $r) => str_starts_with((string) $r->getName(), 'admin.')
            && in_array('GET', $r->methods(), true)
            && ! in_array($r->getName(), self::SKIP, true));
    }

    private function urlFor(Route $route): ?string
    {
        $params = [];
        foreach ($route->parameterNames() as $name) {
            $value = $this->paramValue($route->getName(), $name);
            if ($value === null && ! str_contains($route->uri(), '{'.$name.'?}')) {
                return null;
            }
            if ($value !== null) {
                $params[$name] = $value;
            }
        }

        return route($route->getName(), $params);
    }

    private function paramValue(string $routeName, string $name): mixed
    {
        return match ($name) {
            'product' => Product::query()->first(),
            'category' => Category::query()->first(),
            'sport' => SportCategory::query()->first(),
            'group' => str_starts_with($routeName, 'admin.settings') ? 'general' : KitGroup::query()->first(),
            'option' => KitOption::query()->first(),
            'inquiry' => Enquiry::query()->first(),
            'customer' => Customer::query()->first(),
            'banner' => Banner::query()->first(),
            'page' => Page::query()->first(),
            'post' => Post::query()->first(),
            'faq' => Faq::query()->first(),
            'user' => User::query()->first(),
            'role' => Role::query()->first(),
            'redirect' => Redirect::query()->first(),
            'image' => ProductImage::query()->first(),
            'section' => array_key_first(SectionController::schema()),
            default => null,
        };
    }

    private function makeRecords(): void
    {
        $customer = Customer::query()->create(['name' => 'Ada Club', 'email' => 'ada@example.com']);
        Enquiry::query()->create([
            'name' => 'Ada Club', 'email' => 'ada@example.com', 'club' => 'Ada FC', 'sport' => 'Football',
            'quantity' => '20', 'details' => 'Need 20 kits', 'type' => 'general', 'customer_id' => $customer->id,
        ]);
        Page::query()->create(['title' => 'About', 'slug' => 'about', 'content' => 'x']);
        Post::query()->create(['title' => 'News', 'slug' => 'news', 'content' => 'x']);
        Faq::query()->create(['question' => 'Q?', 'answer' => 'A.']);
        Redirect::query()->create(['from_path' => '/old', 'to_path' => '/new']);
    }
}
