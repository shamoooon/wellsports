<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'permissions', 'is_system'];

    protected function casts(): array
    {
        return ['permissions' => 'array', 'is_system' => 'boolean'];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->slug === 'super-admin' || in_array('*', $this->permissions ?? [], true);
    }

    public function allows(string $permission): bool
    {
        return $this->isSuperAdmin() || in_array($permission, $this->permissions ?? [], true);
    }

    /**
     * Create the default roles if they are missing.
     */
    public static function ensureDefaults(): void
    {
        foreach (config('admin.default_roles') as $slug => $role) {
            static::firstOrCreate(['slug' => $slug], $role + ['is_system' => true]);
        }
    }
}
