<?php

namespace Tests\Feature\Admin;

use App\Models\Role;
use App\Models\User;

class StaffEscalationTest extends AdminTestCase
{
    private function staffManager(): User
    {
        $role = Role::create(['name' => 'HR', 'slug' => 'hr', 'permissions' => ['users.manage']]);
        $user = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $this->actingAs($user);

        return $user;
    }

    public function test_non_super_admin_cannot_create_a_super_admin(): void
    {
        $this->staffManager();

        $this->post(route('admin.users.store'), [
            'name' => 'Sneaky', 'email' => 'sneaky@example.com', 'is_active' => 1,
            'role_id' => Role::where('slug', 'super-admin')->value('id'),
            'password' => 'Secret123', 'password_confirmation' => 'Secret123',
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.com']);
    }

    public function test_non_super_admin_cannot_edit_or_delete_a_super_admin(): void
    {
        $boss = $this->admin();
        $this->staffManager();

        $this->put(route('admin.users.update', $boss), [
            'name' => $boss->name, 'email' => $boss->email, 'is_active' => 1, 'role_id' => $boss->role_id,
            'password' => 'Hijack123', 'password_confirmation' => 'Hijack123',
        ])->assertSessionHas('error');
        $this->delete(route('admin.users.destroy', $boss))->assertSessionHas('error');

        $this->assertModelExists($boss);
        $this->assertFalse(auth()->validate(['email' => $boss->email, 'password' => 'Hijack123']));
    }

    public function test_non_super_admin_can_still_manage_ordinary_staff(): void
    {
        $this->staffManager();

        $this->post(route('admin.users.store'), [
            'name' => 'Sam', 'email' => 'sam@example.com', 'is_active' => 1,
            'role_id' => Role::where('slug', 'sales')->value('id'),
            'password' => 'Secret123', 'password_confirmation' => 'Secret123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'sam@example.com']);
    }

    public function test_super_admin_can_still_create_super_admins(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.users.store'), [
            'name' => 'Co Owner', 'email' => 'co@example.com', 'is_active' => 1,
            'role_id' => Role::where('slug', 'super-admin')->value('id'),
            'password' => 'Secret123', 'password_confirmation' => 'Secret123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'co@example.com']);
    }
}
