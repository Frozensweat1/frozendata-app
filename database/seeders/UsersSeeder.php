<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@frozendata.test'],
            [
                'name' => 'Platform Admin',
                'status' => UserStatus::Active,
                'password' => Hash::make('password'),
            ]
        );
        $admin->syncRoles([UserRole::Admin->value]);

        $visitor = User::query()->updateOrCreate(
            ['email' => 'user@frozendata.test'],
            [
                'name' => 'Demo User',
                'status' => UserStatus::Active,
                'password' => Hash::make('password'),
            ]
        );
        $visitor->syncRoles([UserRole::Visitor->value]);
    }
}
