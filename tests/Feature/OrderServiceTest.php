<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Bundle;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_order_uses_discounted_price_and_debits_wallet(): void
    {
        $agent = User::factory()->agent()->create();
        $bundle = Bundle::factory()->create([
            'retail_price' => 1500,
            'agent_price' => 1000,
        ]);
        $agent->wallet()->update(['balance' => 10000]);

        $order = app(OrderService::class)->createAgentOrder(
            agent: $agent,
            bundle: $bundle,
            phoneNumber: '08012345678',
            quantity: 2
        );

        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertSame('2000.00', $order->total_amount);
        $this->assertDatabaseHas('wallets', [
            'user_id' => $agent->id,
            'balance' => 8000,
        ]);
    }

    public function test_invalid_transition_is_rejected(): void
    {
        $user = User::factory()->create();
        $bundle = Bundle::factory()->create();

        $order = app(OrderService::class)->createVisitorOrder(
            user: $user,
            bundle: $bundle,
            phoneNumber: '08012345678',
            quantity: 1
        );

        $this->expectException(InvalidOrderTransitionException::class);

        app(OrderService::class)->updateStatus($order, OrderStatus::Fulfilled);
    }
}
