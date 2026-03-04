<?php

namespace App\Livewire\Agent;

use App\Enums\WalletTransactionType;
use Livewire\Component;
use Livewire\WithPagination;

class WalletHistory extends Component
{
    use WithPagination;

    public string $type = '';

    public string $reference = '';

    public string $startDate = '';

    public string $endDate = '';

    public int $perPage = 20;

    public function updatedType(): void
    {
        $this->resetPage();
    }

    public function updatedReference(): void
    {
        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();

        $query = $user->walletTransactions()->latest();

        if ($this->type !== '') {
            $query->where('type', $this->type);
        }

        if ($this->reference !== '') {
            $query->where('reference', 'like', '%'.$this->reference.'%');
        }

        if ($this->startDate !== '') {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate !== '') {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return view('livewire.agent.wallet-history', [
            'transactions' => $query->paginate($this->perPage),
            'types' => WalletTransactionType::values(),
        ])->layout('layouts.app');
    }
}
