<?php

namespace App\Livewire\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DashboardStats extends Component
{
    public string $startDate = '';

    public string $endDate = '';

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->toDateString();
    }

    public function render()
    {
        abort_unless(Auth::user()?->hasRole(UserRole::Admin->value), 403);

        $orders = Order::query()
            ->whereBetween('created_at', [$this->startDate.' 00:00:00', $this->endDate.' 23:59:59']);

        $fulfilled = (clone $orders)->where('status', OrderStatus::Fulfilled)->count();
        $paid = (clone $orders)->whereIn('status', [OrderStatus::Paid, OrderStatus::Processing, OrderStatus::Fulfilled])->count();
        $revenue = (clone $orders)
            ->whereIn('status', [OrderStatus::Paid, OrderStatus::Processing, OrderStatus::Fulfilled])
            ->sum('total_amount');

        $topAgents = User::role(UserRole::Agent->value)
            ->withSum(['orders as sales_amount' => function ($query): void {
                $query->whereBetween('created_at', [$this->startDate.' 00:00:00', $this->endDate.' 23:59:59'])
                    ->whereIn('status', [OrderStatus::Paid, OrderStatus::Processing, OrderStatus::Fulfilled]);
            }], 'total_amount')
            ->orderByDesc('sales_amount')
            ->limit(5)
            ->get();

        $topNetworks = DB::table('orders')
            ->join('networks', 'networks.id', '=', 'orders.network_id')
            ->select('networks.name', DB::raw('COUNT(orders.id) as total_orders'), DB::raw('SUM(orders.total_amount) as total_revenue'))
            ->whereBetween('orders.created_at', [$this->startDate.' 00:00:00', $this->endDate.' 23:59:59'])
            ->whereIn('orders.status', [OrderStatus::Paid->value, OrderStatus::Processing->value, OrderStatus::Fulfilled->value])
            ->groupBy('networks.name')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        return view('livewire.admin.dashboard-stats', [
            'fulfilledOrdersCount' => $fulfilled,
            'paidOrdersCount' => $paid,
            'revenue' => $revenue,
            'salesCount' => (clone $orders)->count(),
            'topAgents' => $topAgents,
            'topNetworks' => $topNetworks,
        ])->layout('layouts.app');
    }
}
