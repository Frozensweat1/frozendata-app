<?php

namespace Tests\Feature;

use App\Exceptions\InsufficientWalletBalanceException;
use App\Models\User;
use App\Models\Wallet;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_debits_wallet_and_records_transaction(): void
    {
        $user = User::factory()->create();
        Wallet::factory()->create([
            'user_id' => $user->id,
            'balance' => 1000,
        ]);

        $wallet = app(WalletService::class)->debit(
            user: $user,
            amount: 250,
            description: 'Bundle purchase'
        );

        $this->assertSame('750.00', $wallet->balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'type' => 'debit',
            'amount' => 250,
            'balance_after' => 750,
        ]);
    }

    public function test_it_throws_for_insufficient_balance(): void
    {
        $user = User::factory()->create();
        Wallet::factory()->create([
            'user_id' => $user->id,
            'balance' => 50,
        ]);

        $this->expectException(InsufficientWalletBalanceException::class);

        app(WalletService::class)->debit(
            user: $user,
            amount: 100,
            description: 'Bundle purchase'
        );
    }
}
