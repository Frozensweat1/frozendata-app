<?php

namespace App\Livewire\Agent;

use App\Services\PaymentService;
use Livewire\Component;

class WalletFunding extends Component
{
    public float $amount = 0;

    public function fundWallet(PaymentService $paymentService)
    {
        $validated = $this->validate([
            'amount' => ['required', 'numeric', 'min:100'],
        ]);

        $user = auth()->user();
        $payment = $paymentService->initializeWalletFunding($user, (float) $validated['amount']);
        $checkout = $paymentService->createCheckoutSession(
            payment: $payment,
            email: $user->email,
            callbackUrl: route('payments.callback'),
            metadata: ['user_id' => $user->id]
        );

        return redirect()->away($checkout['authorization_url']);
    }

    public function render()
    {
        return view('livewire.agent.wallet-funding', [
            'wallet' => auth()->user()?->wallet,
        ])->layout('layouts.app');
    }
}
