<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_id' => Order::factory(),
            'reference' => 'FD-'.strtoupper(Str::random(16)),
            'amount' => fake()->randomFloat(2, 100, 5000),
            'currency' => 'GHS',
            'gateway' => 'paystack',
            'purpose' => 'order_payment',
            'status' => PaymentStatus::Pending,
        ];
    }
}
