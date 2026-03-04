<?php

namespace Database\Seeders;

use App\Models\Bundle;
use App\Models\Network;
use Illuminate\Database\Seeder;

class BundlesSeeder extends Seeder
{
    public function run(): void
    {
        $bundleTemplates = [
            ['name' => 'Daily 500MB', 'size_mb' => 500, 'validity_days' => 1, 'retail_price' => 350, 'agent_price' => 320],
            ['name' => 'Weekly 2GB', 'size_mb' => 2000, 'validity_days' => 7, 'retail_price' => 1400, 'agent_price' => 1280],
            ['name' => 'Monthly 5GB', 'size_mb' => 5000, 'validity_days' => 30, 'retail_price' => 3200, 'agent_price' => 2950],
            ['name' => 'Monthly 10GB', 'size_mb' => 10000, 'validity_days' => 30, 'retail_price' => 5800, 'agent_price' => 5400],
        ];

        $networks = Network::query()->get();

        foreach ($networks as $network) {
            foreach ($bundleTemplates as $bundle) {
                Bundle::query()->updateOrCreate(
                    [
                        'network_id' => $network->id,
                        'name' => $bundle['name'],
                    ],
                    [
                        'size_mb' => $bundle['size_mb'],
                        'validity_days' => $bundle['validity_days'],
                        'retail_price' => $bundle['retail_price'],
                        'agent_price' => $bundle['agent_price'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
