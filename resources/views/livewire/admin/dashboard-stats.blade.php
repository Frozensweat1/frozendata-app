<div class="d-grid gap-4">
    <div class="card">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">From</label>
                    <input type="date" class="form-control" wire:model.live="startDate">
                </div>
                <div class="col-md-4">
                    <label class="form-label">To</label>
                    <input type="date" class="form-control" wire:model.live="endDate">
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card"><div class="card-body"><h6>Total Sales</h6><h3>{{ $salesCount }}</h3></div></div>
        </div>
        <div class="col-md-3">
            <div class="card"><div class="card-body"><h6>Paid Orders</h6><h3>{{ $paidOrdersCount }}</h3></div></div>
        </div>
        <div class="col-md-3">
            <div class="card"><div class="card-body"><h6>Fulfilled Orders</h6><h3>{{ $fulfilledOrdersCount }}</h3></div></div>
        </div>
        <div class="col-md-3">
            <div class="card"><div class="card-body"><h6>Revenue</h6><h3>{{ config('services.paystack.currency', 'GHS') }} {{ number_format($revenue, 2) }}</h3></div></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h6 class="mb-0">Top Agents</h6></div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead><tr><th>Agent</th><th>Sales</th></tr></thead>
                        <tbody>
                            @forelse ($topAgents as $agent)
                                <tr><td>{{ $agent->name }}</td><td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format((float) $agent->sales_amount, 2) }}</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-muted text-center">No records.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h6 class="mb-0">Top Networks</h6></div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead><tr><th>Network</th><th>Orders</th><th>Revenue</th></tr></thead>
                        <tbody>
                            @forelse ($topNetworks as $network)
                                <tr>
                                    <td>{{ $network->name }}</td>
                                    <td>{{ $network->total_orders }}</td>
                                    <td>{{ config('services.paystack.currency', 'GHS') }} {{ number_format((float) $network->total_revenue, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted text-center">No records.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
