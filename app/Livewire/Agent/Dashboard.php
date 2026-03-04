<?php

namespace App\Livewire\Agent;

use App\Models\Order;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        $wallet = $user?->wallet;
        $recentOrders = Order::query()
            ->where('user_id', $user?->id)
            ->with(['bundle', 'network'])
            ->latest()
            ->limit(10)
            ->get();

        $transactions = $user?->wallet?->transactions()
            ->latest()
            ->limit(10)
            ->get() ?? collect();

        return view('livewire.agent.dashboard', [
            'wallet' => $wallet,
            'recentOrders' => $recentOrders,
            'transactions' => $transactions,
        ])->layout('layouts.app');
    }
}
