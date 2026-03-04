<div class="card">
    <div class="card-header">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" wire:model.live="status">
                    <option value="">All</option>
                    @foreach ($statuses as $item)
                        <option value="{{ $item }}">{{ ucfirst($item) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="date" class="form-control" wire:model.live="startDate">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="date" class="form-control" wire:model.live="endDate">
            </div>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Network</th>
                    <th>Bundle</th>
                    <th>Phone</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->network->name }}</td>
                        <td>{{ $order->bundle->name }}</td>
                        <td>{{ $order->phone_number }}</td>
                        <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            <span class="badge {{ $this->statusBadgeClass($order->status) }}">
                                {{ ucfirst($order->status->value) }}
                            </span>
                        </td>
                        <td>
                            <select class="form-select form-select-sm"
                                    wire:change="updateStatus({{ $order->id }}, $event.target.value)">
                                @foreach ($statuses as $item)
                                    <option value="{{ $item }}" @selected($order->status->value === $item)>
                                        {{ ucfirst($item) }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $orders->links() }}
    </div>
</div>
