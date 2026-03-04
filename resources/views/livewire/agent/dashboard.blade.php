<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Wallet Balance</h6>
                <h2 class="mb-0">{{ config('services.paystack.currency', 'GHS') }} {{ number_format((float) ($wallet?->balance ?? 0), 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Wallet Transactions</h6>
                <a href="{{ route('agent.wallet.history') }}" class="btn btn-sm btn-outline-primary">View Full History</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Balance After</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ ucfirst($transaction->type->value) }}</td>
                                <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($transaction->amount, 2) }}</td>
                                <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($transaction->balance_after, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No transactions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Recent Orders</h6></div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Network</th>
                            <th>Bundle</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $order->network->name }}</td>
                                <td>{{ $order->bundle->name }}</td>
                                <td>{{ $order->phone_number }}</td>
                                <td>{{ ucfirst($order->status->value) }}</td>
                                <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
