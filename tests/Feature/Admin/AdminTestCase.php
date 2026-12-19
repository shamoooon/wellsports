<?php

namespace Tests\Feature\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::ensureDefaults();
    }

    protected function admin(string $role = 'super-admin', array $attributes = []): User
    {
        return User::factory()->create($attributes + [
            'role_id' => Role::where('slug', $role)->value('id'),
            'is_active' => true,
        ]);
    }

    protected function actingAsAdmin(string $role = 'super-admin'): User
    {
        $user = $this->admin($role);
        $this->actingAs($user);

        return $user;
    }
}
