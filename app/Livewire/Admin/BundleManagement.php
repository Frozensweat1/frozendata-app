<?php

namespace App\Livewire\Admin;

use App\Models\Bundle;
use App\Models\Network;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class BundleManagement extends Component
{
    use AuthorizesRequests;

    public ?int $bundleId = null;

    public int $networkId = 0;

    public string $name = '';

    public int $sizeMb = 0;

    public int $validityDays = 1;

    public float $retailPrice = 0;

    public float $agentPrice = 0;

    public bool $isActive = true;

    public function edit(int $id): void
    {
        $bundle = Bundle::query()->findOrFail($id);
        $this->authorize('update', $bundle);

        $this->bundleId = $bundle->id;
        $this->networkId = $bundle->network_id;
        $this->name = $bundle->name;
        $this->sizeMb = $bundle->size_mb;
        $this->validityDays = $bundle->validity_days;
        $this->retailPrice = (float) $bundle->retail_price;
        $this->agentPrice = (float) $bundle->agent_price;
        $this->isActive = $bundle->is_active;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'networkId' => ['required', 'integer', 'exists:networks,id'],
            'name' => ['required', 'string', 'max:120'],
            'sizeMb' => ['required', 'integer', 'min:1'],
            'validityDays' => ['required', 'integer', 'min:1'],
            'retailPrice' => ['required', 'numeric', 'gt:0'],
            'agentPrice' => ['required', 'numeric', 'gt:0', 'lte:retailPrice'],
            'isActive' => ['required', 'boolean'],
        ]);

        $payload = [
            'network_id' => $validated['networkId'],
            'name' => $validated['name'],
            'size_mb' => $validated['sizeMb'],
            'validity_days' => $validated['validityDays'],
            'retail_price' => $validated['retailPrice'],
            'agent_price' => $validated['agentPrice'],
            'is_active' => $validated['isActive'],
        ];

        if ($this->bundleId) {
            $bundle = Bundle::query()->findOrFail($this->bundleId);
            $this->authorize('update', $bundle);
            $bundle->update($payload);
        } else {
            $this->authorize('create', Bundle::class);
            Bundle::create($payload);
        }

        $this->reset(['bundleId', 'networkId', 'name', 'sizeMb', 'validityDays', 'retailPrice', 'agentPrice', 'isActive']);
        $this->isActive = true;
    }

    public function render()
    {
        $this->authorize('viewAny', Bundle::class);

        return view('livewire.admin.bundle-management', [
            'bundles' => Bundle::query()->with('network')->latest()->paginate(20),
            'networks' => Network::query()->orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}
