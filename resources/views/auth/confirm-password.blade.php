<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Confirm Password</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.confirm') }}" class="d-grid gap-3">
                        @csrf
                        <div>
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required autofocus>
                            @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <x-action-button type="submit" icon="bi bi-check-circle">
                            Confirm
                        </x-action-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
