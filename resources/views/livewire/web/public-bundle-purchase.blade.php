<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Networks and Bundles</h5>
            </div>
            <div class="card-body">
                @foreach ($networks as $network)
                    <div class="mb-4">
                        <h6>{{ $network->name }}</h6>
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Bundle</th>
                                        <th>Size</th>
                                        <th>Validity</th>
                                        <th>Retail Price</th>
                                        <th>Select</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($network->bundles as $bundle)
                                        <tr>
                                            <td>{{ $bundle->name }}</td>
                                            <td>{{ number_format($bundle->size_mb) }} MB</td>
                                            <td>{{ $bundle->validity_days }} days</td>
                                            <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($bundle->retail_price, 2) }}</td>
                                            <td>
                                                <input type="radio" wire:model="bundleId" value="{{ $bundle->id }}">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Checkout</h5>
            </div>
            <div class="card-body">
                <form wire:submit="purchase" class="d-grid gap-3">
                    <div>
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" wire:model="name">
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" wire:model="email">
                        @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="form-label">Phone Number</label>
                        <input type="text" class="form-control" wire:model="phoneNumber">
                        @error('phoneNumber') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    @error('bundleId') <div class="text-danger small">{{ $message }}</div> @enderror
                    <x-action-button type="submit" icon="bi bi-credit-card" wire-target="purchase" loading-text="Redirecting...">
                        Proceed to Paystack
                    </x-action-button>
                </form>
            </div>
        </div>
    </div>
</div>
