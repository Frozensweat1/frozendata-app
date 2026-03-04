<?php

namespace Tests\Feature;

use App\Enums\WalletTransactionType;
use App\Livewire\Agent\WalletHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AgentWalletHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_view_wallet_history_page(): void
    {
        $agent = User::factory()->agent()->create();

        $agent->wallet->transactions()->create([
            'user_id' => $agent->id,
            'type' => WalletTransactionType::Credit,
            'amount' => 5000,
            'balance_before' => 0,
            'balance_after' => 5000,
            'reference' => 'DEP-001',
            'description' => 'Wallet funding',
        ]);

        $this->actingAs($agent)
            ->get(route('agent.wallet.history'))
            ->assertOk()
            ->assertSee('Wallet Transaction History')
            ->assertSee('DEP-001');
    }

    public function test_agent_can_filter_transactions_by_type(): void
    {
        $agent = User::factory()->agent()->create();

        $agent->wallet->transactions()->create([
            'user_id' => $agent->id,
            'type' => WalletTransactionType::Credit,
            'amount' => 5000,
            'balance_before' => 0,
            'balance_after' => 5000,
            'reference' => 'DEP-001',
            'description' => 'Wallet funding',
        ]);

        $agent->wallet->transactions()->create([
            'user_id' => $agent->id,
            'type' => WalletTransactionType::Debit,
            'amount' => 1000,
            'balance_before' => 5000,
            'balance_after' => 4000,
            'reference' => 'PUR-001',
            'description' => 'Bundle purchase',
        ]);

        $this->actingAs($agent);

        Livewire::test(WalletHistory::class)
            ->set('type', WalletTransactionType::Credit->value)
            ->assertSee('DEP-001')
            ->assertDontSee('PUR-001');
    }
}
