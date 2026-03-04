<?php

namespace Database\Factories;

use App\Models\Bundle;
use App\Models\Network;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bundle>
 */
class BundleFactory extends Factory
{
    protected $model = Bundle::class;

    public function definition(): array
    {
        $retail = fake()->randomFloat(2, 100, 5000);

        return [
            'network_id' => Network::factory(),
            'name' => fake()->words(2, true),
            'size_mb' => fake()->numberBetween(100, 10000),
            'validity_days' => fake()->numberBetween(1, 90),
            'retail_price' => $retail,
            'agent_price' => max(50, $retail - fake()->randomFloat(2, 10, 100)),
            'is_active' => true,
        ];
    }
}
