<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PaymentService
{
    public const PURPOSE_ORDER_PAYMENT = 'order_payment';

    public const PURPOSE_WALLET_FUNDING = 'wallet_funding';

    public function __construct(
        private HttpFactory $http,
        private OrderService $orderService,
        private WalletService $walletService
    ) {}

    public function initializeOrderPayment(Order $order): Payment
    {
        return Payment::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'reference' => $this->generateReference(),
            'amount' => (float) $order->total_amount,
            'currency' => (string) config('services.paystack.currency', 'GHS'),
            'gateway' => 'paystack',
            'purpose' => self::PURPOSE_ORDER_PAYMENT,
            'status' => PaymentStatus::Pending,
        ]);
    }

    public function initializeWalletFunding(User $user, float $amount): Payment
    {
        return Payment::create([
            'user_id' => $user->id,
            'reference' => $this->generateReference(),
            'amount' => $amount,
            'currency' => (string) config('services.paystack.currency', 'GHS'),
            'gateway' => 'paystack',
            'purpose' => self::PURPOSE_WALLET_FUNDING,
            'status' => PaymentStatus::Pending,
        ]);
    }

    /**
     * @param  array<string, mixed>  $metadata
     * @return array{authorization_url: string, access_code: string, reference: string}
     */
    public function createCheckoutSession(Payment $payment, string $email, string $callbackUrl, array $metadata = []): array
    {
        $response = $this->paystackClient()
            ->post('/transaction/initialize', [
                'email' => $email,
                'amount' => (int) round(((float) $payment->amount) * 100),
                'currency' => $payment->currency,
                'reference' => $payment->reference,
                'callback_url' => $callbackUrl,
                'metadata' => array_merge($metadata, [
                    'payment_id' => $payment->id,
                ]),
            ])
            ->throw()
            ->json('data');

        return [
            'authorization_url' => (string) ($response['authorization_url'] ?? ''),
            'access_code' => (string) ($response['access_code'] ?? ''),
            'reference' => (string) ($response['reference'] ?? ''),
        ];
    }

    public function verifyAndApply(string $reference): Payment
    {
        /** @var Payment $payment */
        $payment = Payment::query()->where('reference', $reference)->firstOrFail();
        if ($payment->status === PaymentStatus::Verified) {
            return $payment;
        }

        $response = $this->paystackClient()
            ->get('/transaction/verify/'.$reference)
            ->throw()
            ->json();

        $data = $response['data'] ?? [];
        $isSuccessful = (($data['status'] ?? null) === 'success');
        $paidAmount = ((int) ($data['amount'] ?? 0)) / 100;
        $paidAt = $data['paid_at'] ?? null;

        return DB::transaction(function () use ($payment, $response, $isSuccessful, $paidAmount, $paidAt): Payment {
            $payment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($payment->status === PaymentStatus::Verified) {
                return $payment;
            }

            if (! $isSuccessful || abs((float) $payment->amount - (float) $paidAmount) > 0.01) {
                $payment->status = PaymentStatus::Failed;
                $payment->gateway_payload = $response;
                $payment->verified_at = now();
                $payment->save();

                if ($payment->order_id) {
                    $this->orderService->updateStatus($payment->order, OrderStatus::Failed, 'Payment verification failed.');
                }

                return $payment->refresh();
            }

            $payment->status = PaymentStatus::Verified;
            $payment->gateway_payload = $response;
            $payment->paid_at = $paidAt ? Carbon::parse($paidAt) : now();
            $payment->verified_at = now();
            $payment->save();

            if ($payment->purpose === self::PURPOSE_WALLET_FUNDING) {
                $this->walletService->credit(
                    user: $payment->user,
                    amount: (float) $payment->amount,
                    description: 'Wallet funding via Paystack',
                    payment: $payment,
                    reference: $payment->reference
                );
            }

            if ($payment->purpose === self::PURPOSE_ORDER_PAYMENT && $payment->order_id) {
                $this->orderService->updateStatus($payment->order, OrderStatus::Paid, 'Payment verified.');
            }

            return $payment->refresh();
        });
    }

    public function hasValidWebhookSignature(string $payload, ?string $signature): bool
    {
        if (! is_string($signature) || $signature === '') {
            return false;
        }

        $secret = (string) config('services.paystack.secret');
        if ($secret === '') {
            return false;
        }

        $hash = hash_hmac('sha512', $payload, $secret);

        return hash_equals($hash, $signature);
    }

    private function paystackClient(): PendingRequest
    {
        $secret = trim((string) config('services.paystack.secret'));
        $secret = preg_replace('/^Bearer\s+/i', '', $secret) ?? '';

        if ($secret === '') {
            throw new InvalidArgumentException('PAYSTACK_SECRET is missing. Set it in your environment configuration.');
        }

        return $this->http->withToken($secret)
            ->baseUrl((string) config('services.paystack.base_url'))
            ->acceptJson();
    }

    private function generateReference(): string
    {
        return 'FD-'.strtoupper(Str::random(16));
    }
}
