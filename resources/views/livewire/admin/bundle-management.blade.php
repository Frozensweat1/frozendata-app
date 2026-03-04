<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">{{ $bundleId ? 'Edit Bundle' : 'New Bundle' }}</h6></div>
            <div class="card-body">
                <form wire:submit="save" class="d-grid gap-3">
                    <div>
                        <label class="form-label">Network</label>
                        <select class="form-select" wire:model="networkId">
                            <option value="">Select</option>
                            @foreach ($networks as $network)
                                <option value="{{ $network->id }}">{{ $network->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label class="form-label">Name</label><input type="text" class="form-control" wire:model="name"></div>
                    <div><label class="form-label">Size (MB)</label><input type="number" class="form-control" wire:model="sizeMb"></div>
                    <div><label class="form-label">Validity (days)</label><input type="number" class="form-control" wire:model="validityDays"></div>
                    <div><label class="form-label">Retail Price</label><input type="number" class="form-control" wire:model="retailPrice" step="0.01"></div>
                    <div><label class="form-label">Agent Price</label><input type="number" class="form-control" wire:model="agentPrice" step="0.01"></div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" wire:model="isActive" id="bundleActive">
                        <label class="form-check-label" for="bundleActive">Active</label>
                    </div>
                    <x-action-button type="submit" icon="bi bi-check-circle" wire-target="save" loading-text="Saving...">
                        Save
                    </x-action-button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Bundles</h6></div>
            <div class="card-body table-responsive">
                <table class="table table-striped align-middle">
                    <thead><tr><th>Network</th><th>Name</th><th>Retail</th><th>Agent</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($bundles as $bundle)
                            <tr>
                                <td>{{ $bundle->network->name }}</td>
                                <td>{{ $bundle->name }}</td>
                                <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($bundle->retail_price, 2) }}</td>
                                <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($bundle->agent_price, 2) }}</td>
                                <td>{{ $bundle->is_active ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <x-action-button
                                        size="sm"
                                        variant="outline-primary"
                                        icon="bi bi-pencil-square"
                                        wire:click="edit({{ $bundle->id }})"
                                        wire-target="edit({{ $bundle->id }})"
                                        loading-text="Loading..."
                                    >
                                        Edit
                                    </x-action-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $bundles->links() }}
            </div>
        </div>
    </div>
</div>
