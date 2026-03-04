<?php

namespace App\Livewire\Agent;

use App\Models\Bundle;
use App\Models\Network;
use App\Services\OrderService;
use Livewire\Component;

class BundlePurchase extends Component
{
    public int $bundleId = 0;

    public string $phoneNumber = '';

    public function buy(OrderService $orderService): void
    {
        $validated = $this->validate([
            'bundleId' => ['required', 'integer', 'exists:bundles,id'],
            'phoneNumber' => ['required', 'string', 'max:20'],
        ]);

        /** @var Bundle $bundle */
        $bundle = Bundle::query()
            ->whereKey($validated['bundleId'])
            ->where('is_active', true)
            ->firstOrFail();

        $orderService->createAgentOrder(
            agent: auth()->user(),
            bundle: $bundle,
            phoneNumber: $validated['phoneNumber'],
            quantity: 1
        );

        session()->flash('status', 'Bundle order placed successfully.');
        $this->reset(['bundleId', 'phoneNumber']);
    }

    public function render()
    {
        return view('livewire.agent.bundle-purchase', [
            'networks' => Network::query()
                ->where('is_active', true)
                ->with(['bundles' => function ($query): void {
                    $query->where('is_active', true)->orderBy('agent_price');
                }])
                ->orderBy('name')
                ->get(),
        ])->layout('layouts.app');
    }
}
