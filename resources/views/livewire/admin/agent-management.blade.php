<div class="card">
    <div class="card-header"><h6 class="mb-0">Agents</h6></div>
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Wallet</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($agents as $agent)
                    <tr>
                        <td>{{ $agent->name }}</td>
                        <td>{{ $agent->email }}</td>
                        <td>{{ ucfirst($agent->status->value) }}</td>
                        <td>{{ $agent->wallet ? config('services.paystack.currency', 'GHS').' '.number_format($agent->wallet->balance, 2) : 'Not created' }}</td>
                        <td class="d-flex gap-2">
                            <x-action-button
                                size="sm"
                                variant="outline-secondary"
                                icon="bi bi-safe2"
                                wire:click="ensureWallet({{ $agent->id }})"
                                wire-target="ensureWallet({{ $agent->id }})"
                                loading-text="Applying..."
                            >
                                Ensure Wallet
                            </x-action-button>
                            <x-action-button
                                size="sm"
                                variant="outline-primary"
                                icon="bi bi-arrow-repeat"
                                wire:click="toggleStatus({{ $agent->id }})"
                                wire-target="toggleStatus({{ $agent->id }})"
                                loading-text="Updating..."
                            >
                                Toggle Status
                            </x-action-button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No agents found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $agents->links() }}
    </div>
</div>
