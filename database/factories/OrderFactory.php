<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Bundle;
use App\Models\Network;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 5);
        $unitPrice = fake()->randomFloat(2, 100, 5000);

        return [
            'user_id' => User::factory(),
            'bundle_id' => Bundle::factory(),
            'network_id' => function (array $attributes): int {
                return Bundle::query()->find($attributes['bundle_id'])?->network_id
                    ?? Network::factory()->create()->id;
            },
            'phone_number' => fake()->numerify('080########'),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_amount' => $quantity * $unitPrice,
            'is_agent_pricing' => false,
            'status' => OrderStatus::Pending,
        ];
    }
}
