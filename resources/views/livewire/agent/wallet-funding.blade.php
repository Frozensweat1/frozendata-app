<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Wallet Funding</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">Current balance: <strong>{{ config('services.paystack.currency', 'GHS') }} {{ number_format((float) ($wallet?->balance ?? 0), 2) }}</strong></p>
                <form wire:submit="fundWallet" class="d-grid gap-3">
                    <div>
                        <label class="form-label">Amount</label>
                        <input type="number" class="form-control" wire:model="amount" min="100" step="0.01">
                        @error('amount') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <x-action-button type="submit" icon="bi bi-credit-card" wire-target="fundWallet" loading-text="Redirecting...">
                        Pay with Paystack
                    </x-action-button>
                </form>
            </div>
        </div>
    </div>
</div>
