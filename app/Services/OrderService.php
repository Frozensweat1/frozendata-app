<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Bundle;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private WalletService $walletService
    ) {}

    public function createVisitorOrder(
        User $user,
        Bundle $bundle,
        string $phoneNumber,
        int $quantity
    ): Order {
        return DB::transaction(function () use ($user, $bundle, $phoneNumber, $quantity): Order {
            $unitPrice = (float) $bundle->retail_price;
            $total = $unitPrice * $quantity;

            return Order::create([
                'user_id' => $user->id,
                'network_id' => $bundle->network_id,
                'bundle_id' => $bundle->id,
                'phone_number' => $phoneNumber,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $total,
                'is_agent_pricing' => false,
                'status' => OrderStatus::Pending,
            ]);
        });
    }

    public function createAgentOrder(
        User $agent,
        Bundle $bundle,
        string $phoneNumber,
        int $quantity
    ): Order {
        return DB::transaction(function () use ($agent, $bundle, $phoneNumber, $quantity): Order {
            $unitPrice = (float) $bundle->agent_price;
            $total = $unitPrice * $quantity;

            $order = Order::create([
                'user_id' => $agent->id,
                'network_id' => $bundle->network_id,
                'bundle_id' => $bundle->id,
                'phone_number' => $phoneNumber,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $total,
                'is_agent_pricing' => true,
                'status' => OrderStatus::Paid,
            ]);

            $this->walletService->debit(
                user: $agent,
                amount: $total,
                description: 'Bundle purchase',
                order: $order,
                meta: ['bundle_id' => $bundle->id, 'quantity' => $quantity]
            );

            return $order->refresh();
        });
    }

    public function updateStatus(Order $order, OrderStatus $targetStatus, ?string $note = null): Order
    {
        if (! $this->canTransition($order->status, $targetStatus)) {
            throw new InvalidOrderTransitionException(sprintf(
                'Cannot transition order from [%s] to [%s].',
                $order->status->value,
                $targetStatus->value
            ));
        }

        $order->status = $targetStatus;
        $order->fulfillment_note = $note;
        $order->fulfilled_at = $targetStatus === OrderStatus::Fulfilled ? now() : null;
        $order->save();

        return $order->refresh();
    }

    public function canTransition(OrderStatus $from, OrderStatus $to): bool
    {
        if ($from === $to) {
            return true;
        }

        return in_array($to, match ($from) {
            OrderStatus::Pending => [OrderStatus::Paid, OrderStatus::Failed],
            OrderStatus::Paid => [OrderStatus::Processing, OrderStatus::Failed],
            OrderStatus::Processing => [OrderStatus::Fulfilled, OrderStatus::Failed],
            OrderStatus::Fulfilled, OrderStatus::Failed => [],
        }, true);
    }
}
