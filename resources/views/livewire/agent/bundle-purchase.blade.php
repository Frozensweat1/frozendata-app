<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Buy Bundle (Agent Pricing)</h5></div>
            <div class="card-body">
                @foreach ($networks as $network)
                    <h6>{{ $network->name }}</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Bundle</th>
                                    <th>Size</th>
                                    <th>Validity</th>
                                    <th>Agent Price</th>
                                    <th>Select</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($network->bundles as $bundle)
                                    <tr>
                                        <td>{{ $bundle->name }}</td>
                                        <td>{{ number_format($bundle->size_mb) }} MB</td>
                                        <td>{{ $bundle->validity_days }} days</td>
                                        <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($bundle->agent_price, 2) }}</td>
                                        <td><input type="radio" wire:model="bundleId" value="{{ $bundle->id }}"></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Order Details</h5></div>
            <div class="card-body">
                <form wire:submit="buy" class="d-grid gap-3">
                    <div>
                        <label class="form-label">Phone Number</label>
                        <input type="text" class="form-control" wire:model="phoneNumber">
                        @error('phoneNumber') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    @error('bundleId') <div class="text-danger small">{{ $message }}</div> @enderror
                    <x-action-button
                        type="submit"
                        variant="success"
                        icon="bi bi-wallet2"
                        wire-target="buy"
                        loading-text="Processing..."
                    >
                        Buy from Wallet
                    </x-action-button>
                </form>
            </div>
        </div>
    </div>
</div>
