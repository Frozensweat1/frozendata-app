<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Wallet Transaction History</h5>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label class="form-label">Type</label>
                <select class="form-select" wire:model.live="type">
                    <option value="">All</option>
                    @foreach ($types as $item)
                        <option value="{{ $item }}">{{ ucfirst($item) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Reference</label>
                <input type="text" class="form-control" wire:model.live.debounce.300ms="reference" placeholder="Search reference">
            </div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" class="form-control" wire:model.live="startDate">
            </div>
            <div class="col-md-2">
                <label class="form-label">To</label>
                <input type="date" class="form-control" wire:model.live="endDate">
            </div>
            <div class="col-md-2">
                <label class="form-label">Per Page</label>
                <select class="form-select" wire:model.live="perPage">
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Balance Before</th>
                        <th>Balance After</th>
                        <th>Reference</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ ucfirst($transaction->type->value) }}</td>
                            <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format((float) $transaction->amount, 2) }}</td>
                            <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format((float) $transaction->balance_before, 2) }}</td>
                            <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format((float) $transaction->balance_after, 2) }}</td>
                            <td>{{ $transaction->reference ?: '-' }}</td>
                            <td>{{ $transaction->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No wallet transactions found for this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $transactions->links() }}
    </div>
</div>
