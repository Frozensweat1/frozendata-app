<?php

namespace Database\Seeders;

use App\Models\Network;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NetworksSeeder extends Seeder
{
    public function run(): void
    {
        $networkNames = ['MTN', 'Airtel', 'Glo', '9mobile'];

        foreach ($networkNames as $name) {
            Network::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_active' => true,
                ]
            );
        }
    }
}
