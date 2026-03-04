<?php

namespace App\Livewire\Admin;

use App\Models\Network;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use Livewire\Component;

class NetworkManagement extends Component
{
    use AuthorizesRequests;

    public ?int $networkId = null;

    public string $name = '';

    public bool $isActive = true;

    public function edit(int $id): void
    {
        $network = Network::query()->findOrFail($id);
        $this->authorize('update', $network);

        $this->networkId = $network->id;
        $this->name = $network->name;
        $this->isActive = $network->is_active;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'isActive' => ['required', 'boolean'],
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => $validated['isActive'],
        ];

        if ($this->networkId) {
            $network = Network::query()->findOrFail($this->networkId);
            $this->authorize('update', $network);
            $network->update($data);
        } else {
            $this->authorize('create', Network::class);
            Network::create($data);
        }

        $this->reset(['networkId', 'name', 'isActive']);
        $this->isActive = true;
    }

    public function render()
    {
        $this->authorize('viewAny', Network::class);

        return view('livewire.admin.network-management', [
            'networks' => Network::query()->latest()->get(),
        ])->layout('layouts.app');
    }
}
