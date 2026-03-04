<?php

namespace App\Jobs;

use App\Services\PaymentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class VerifyPaymentJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public string $reference
    ) {}

    public function handle(PaymentService $paymentService): void
    {
        $paymentService->verifyAndApply($this->reference);
    }
}
