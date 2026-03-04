<?php

namespace App\Livewire\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class OrderManagement extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public string $status = '';

    public string $startDate = '';

    public string $endDate = '';

    public function updateStatus(int $orderId, string $status, OrderService $orderService): void
    {
        $order = Order::query()->findOrFail($orderId);
        $this->authorize('updateStatus', $order);

        $orderService->updateStatus(
            order: $order,
            targetStatus: OrderStatus::from($status)
        );

        session()->flash('status', 'Order status updated.');
    }

    public function statusBadgeClass(OrderStatus $status): string
    {
        return match ($status) {
            OrderStatus::Pending => 'bg-secondary',
            OrderStatus::Paid => 'bg-success',
            OrderStatus::Processing => 'bg-info text-dark',
            OrderStatus::Fulfilled => 'bg-primary',
            OrderStatus::Failed => 'bg-danger',
        };
    }

    public function render()
    {
        $this->authorize('viewAny', Order::class);

        $query = Order::query()
            ->with(['user', 'network', 'bundle'])
            ->latest();

        if ($this->status !== '') {
            $query->where('status', $this->status);
        }

        if ($this->startDate !== '') {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate !== '') {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return view('livewire.admin.order-management', [
            'orders' => $query->paginate(20),
            'statuses' => OrderStatus::values(),
        ])->layout('layouts.app');
    }
}
