<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Agent Registration</h5></div>
            <div class="card-body">
                <form wire:submit="register" class="d-grid gap-3">
                    <div>
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" wire:model="name">
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" wire:model="email">
                        @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" wire:model="password">
                        @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" wire:model="password_confirmation">
                    </div>
                    <x-action-button type="submit" icon="bi bi-person-plus" wire-target="register" loading-text="Creating...">
                        Create Agent Account
                    </x-action-button>
                </form>
            </div>
        </div>
    </div>
</div>
