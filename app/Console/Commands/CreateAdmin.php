<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create
        {--name= : Full name}
        {--email= : Login email}
        {--password= : Password (prompted when omitted)}
        {--role=super-admin : Role slug}';

    protected $description = 'Create (or promote) an admin panel user';

    public function handle(): int
    {
        Role::ensureDefaults();

        $name = $this->option('name') ?: $this->ask('Name', 'Administrator');
        $email = $this->option('email') ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Password (min 8 characters)');

        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'password' => ['required', Password::min(8)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $role = Role::where('slug', $this->option('role'))->first();
        if (! $role) {
            $this->error('Unknown role: '.$this->option('role'));

            return self::FAILURE;
        }

        $user = User::updateOrCreate(['email' => strtolower($email)], [
            'name' => $name,
            'password' => $password,
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->info("Admin user {$user->email} is ready ({$role->name}). Sign in at ".url('/admin/login'));

        return self::SUCCESS;
    }
}
