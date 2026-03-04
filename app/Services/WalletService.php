<?php

namespace App\Services;

use App\Enums\WalletTransactionType;
use App\Exceptions\InsufficientWalletBalanceException;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function getOrCreateWallet(User $user): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0]
        );
    }

    public function credit(
        User $user,
        float $amount,
        string $description,
        ?Payment $payment = null,
        ?Order $order = null,
        ?string $reference = null,
        array $meta = []
    ): Wallet {
        return DB::transaction(function () use ($user, $amount, $description, $payment, $order, $reference, $meta): Wallet {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->firstOrCreate(
                    ['user_id' => $user->id],
                    ['balance' => 0]
                );

            $before = (float) $wallet->balance;
            $after = $before + $amount;

            $wallet->update(['balance' => $after]);

            $wallet->transactions()->create([
                'user_id' => $user->id,
                'order_id' => $order?->id,
                'payment_id' => $payment?->id,
                'type' => WalletTransactionType::Credit,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'reference' => $reference,
                'description' => $description,
                'meta' => $meta,
            ]);

            return $wallet->refresh();
        });
    }

    public function debit(
        User $user,
        float $amount,
        string $description,
        ?Order $order = null,
        ?Payment $payment = null,
        ?string $reference = null,
        array $meta = []
    ): Wallet {
        return DB::transaction(function () use ($user, $amount, $description, $order, $payment, $reference, $meta): Wallet {
            $wallet = Wallet::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $wallet instanceof Wallet) {
                throw new InsufficientWalletBalanceException('Wallet does not exist for this user.');
            }

            $before = (float) $wallet->balance;
            if ($before < $amount) {
                throw new InsufficientWalletBalanceException('Insufficient wallet balance.');
            }

            $after = $before - $amount;
            $wallet->update(['balance' => $after]);

            $wallet->transactions()->create([
                'user_id' => $user->id,
                'order_id' => $order?->id,
                'payment_id' => $payment?->id,
                'type' => WalletTransactionType::Debit,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'reference' => $reference,
                'description' => $description,
                'meta' => $meta,
            ]);

            return $wallet->refresh();
        });
    }
}
