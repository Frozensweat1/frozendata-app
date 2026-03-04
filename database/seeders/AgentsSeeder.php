<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AgentsSeeder extends Seeder
{
    public function run(): void
    {
        $seedAgents = [
            ['name' => 'Demo Agent', 'email' => 'agent@frozendata.test', 'wallet_balance' => 50000],
            ['name' => 'Agent One', 'email' => 'agent1@frozendata.test', 'wallet_balance' => 15000],
            ['name' => 'Agent Two', 'email' => 'agent2@frozendata.test', 'wallet_balance' => 25000],
        ];

        foreach ($seedAgents as $item) {
            $agent = User::query()->updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'status' => UserStatus::Active,
                    'password' => Hash::make('password'),
                ]
            );

            $agent->syncRoles([UserRole::Agent->value]);

            $agent->wallet()->updateOrCreate(
                ['user_id' => $agent->id],
                ['balance' => $item['wallet_balance']]
            );
        }
    }
}
