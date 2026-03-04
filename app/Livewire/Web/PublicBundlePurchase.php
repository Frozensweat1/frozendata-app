<?php

namespace App\Livewire\Web;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Bundle;
use App\Models\Network;
use App\Models\User;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;

class PublicBundlePurchase extends Component
{
    public int $bundleId = 0;

    public string $phoneNumber = '';

    public string $name = '';

    public string $email = '';

    public function purchase(OrderService $orderService, PaymentService $paymentService)
    {
        $validated = $this->validate([
            'bundleId' => ['required', 'integer', 'exists:bundles,id'],
            'phoneNumber' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        /** @var Bundle $bundle */
        $bundle = Bundle::query()
            ->whereKey($validated['bundleId'])
            ->where('is_active', true)
            ->firstOrFail();

        $user = User::query()->firstOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'status' => UserStatus::Active,
                'password' => Hash::make(Str::random(32)),
            ]
        );
        if (! $user->hasRole(UserRole::Visitor->value)) {
            $user->syncRoles([UserRole::Visitor->value]);
        }

        $order = $orderService->createVisitorOrder(
            user: $user,
            bundle: $bundle,
            phoneNumber: $validated['phoneNumber'],
            quantity: 1
        );

        $payment = $paymentService->initializeOrderPayment($order);
        $checkout = $paymentService->createCheckoutSession(
            payment: $payment,
            email: $validated['email'],
            callbackUrl: route('payments.callback'),
            metadata: ['order_id' => $order->id]
        );

        return redirect()->away($checkout['authorization_url']);
    }

    public function render()
    {
        return view('livewire.web.public-bundle-purchase', [
            'networks' => Network::query()
                ->where('is_active', true)
                ->with(['bundles' => function ($query): void {
                    $query->where('is_active', true)->orderBy('retail_price');
                }])
                ->orderBy('name')
                ->get(),
        ])->layout('layouts.app');
    }
}
