<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Login</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}" class="d-grid gap-3">
                        @csrf
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                            @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                            @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>

                        <x-action-button type="submit" icon="bi bi-box-arrow-in-right">
                            Sign In
                        </x-action-button>

                        <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot password?</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
