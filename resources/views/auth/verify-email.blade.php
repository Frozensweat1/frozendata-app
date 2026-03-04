<x-layouts.app>
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Verify Email Address</h5>
                </div>
                <div class="card-body d-grid gap-3">
                    <p class="mb-0">Before proceeding, please check your email for a verification link.</p>
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <x-action-button type="submit" icon="bi bi-envelope-check">
                            Resend Verification Email
                        </x-action-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
