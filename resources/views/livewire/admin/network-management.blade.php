<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">{{ $networkId ? 'Edit Network' : 'New Network' }}</h6></div>
            <div class="card-body">
                <form wire:submit="save" class="d-grid gap-3">
                    <div>
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" wire:model="name">
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" wire:model="isActive" id="networkIsActive">
                        <label class="form-check-label" for="networkIsActive">Active</label>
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
            <div class="card-header"><h6 class="mb-0">Networks</h6></div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead><tr><th>Name</th><th>Slug</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($networks as $network)
                            <tr>
                                <td>{{ $network->name }}</td>
                                <td>{{ $network->slug }}</td>
                                <td>{{ $network->is_active ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <x-action-button
                                        size="sm"
                                        variant="outline-primary"
                                        icon="bi bi-pencil-square"
                                        wire:click="edit({{ $network->id }})"
                                        wire-target="edit({{ $network->id }})"
                                        loading-text="Loading..."
                                    >
                                        Edit
                                    </x-action-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
