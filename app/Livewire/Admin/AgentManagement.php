<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class AgentManagement extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public function toggleStatus(int $userId): void
    {
        $agent = User::role(UserRole::Agent->value)
            ->whereKey($userId)
            ->firstOrFail();
        $this->authorize('update', $agent);

        $agent->status = $agent->status === UserStatus::Active ? UserStatus::Suspended : UserStatus::Active;
        $agent->save();
    }

    public function ensureWallet(int $userId, WalletService $walletService): void
    {
        $agent = User::role(UserRole::Agent->value)
            ->whereKey($userId)
            ->firstOrFail();
        $this->authorize('update', $agent);

        $walletService->getOrCreateWallet($agent);
        session()->flash('status', 'Wallet is ready for the selected agent.');
    }

    public function render()
    {
        $this->authorize('viewAny', User::class);

        return view('livewire.admin.agent-management', [
            'agents' => User::query()
                ->role(UserRole::Agent->value)
                ->with(['wallet'])
                ->latest()
                ->paginate(20),
        ])->layout('layouts.app');
    }
}
