<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Reset Password</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}" class="d-grid gap-3">
                        @csrf
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control" required>
                            @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                            @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <x-action-button type="submit" icon="bi bi-shield-lock">
                            Reset Password
                        </x-action-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
