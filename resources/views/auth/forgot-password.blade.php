<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Forgot Password</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.email') }}" class="d-grid gap-3">
                        @csrf
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                            @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <x-action-button type="submit" icon="bi bi-envelope">
                            Send Reset Link
                        </x-action-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
