<?php

namespace App\Http\Controllers;

use App\Jobs\VerifyPaymentJob;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaymentWebhookController extends Controller
{
    public function callback(Request $request, PaymentService $paymentService): RedirectResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:100'],
        ]);

        try {
            $paymentService->verifyAndApply($validated['reference']);
            $message = 'Payment verified successfully.';
        } catch (\Throwable) {
            VerifyPaymentJob::dispatch($validated['reference']);
            $message = 'Payment received and queued for verification.';
        }

        return redirect()
            ->route('bundles.public')
            ->with('status', $message);
    }

    public function webhook(Request $request, PaymentService $paymentService): Response
    {
        $signature = $request->header('x-paystack-signature');
        $payload = (string) $request->getContent();

        if (! $paymentService->hasValidWebhookSignature($payload, $signature)) {
            return response(['message' => 'Invalid signature.'], 401);
        }

        $data = $request->json('data', []);
        $reference = $data['reference'] ?? null;

        if (is_string($reference) && $reference !== '') {
            VerifyPaymentJob::dispatch($reference);
        }

        return response(['message' => 'Accepted'], 202);
    }
}
