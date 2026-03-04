<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Application Settings</h5>
    </div>
    <div class="card-body">
        <form wire:submit="save" class="d-grid gap-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" wire:model="appName">
                    @error('appName') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Currency</label>
                    <input type="text" class="form-control text-uppercase" wire:model="currency" maxlength="3">
                    @error('currency') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Logo</label>
                    <input type="file" class="form-control" wire:model="logo" accept="image/*">
                    @error('logo') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    @if ($currentLogoPath)
                        <img src="{{ asset('storage/'.$currentLogoPath) }}" alt="Logo" class="img-thumbnail" style="max-height: 80px;">
                    @endif
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Slogan</label>
                    <input type="text" class="form-control" wire:model="slogan">
                    @error('slogan') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Customer Care Contact</label>
                    <input type="text" class="form-control" wire:model="customerCareContact">
                    @error('customerCareContact') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Support Email</label>
                    <input type="email" class="form-control" wire:model="supportEmail">
                    @error('supportEmail') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">WhatsApp</label>
                    <input type="text" class="form-control" wire:model="whatsapp">
                    @error('whatsapp') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Website</label>
                    <input type="url" class="form-control" wire:model="website">
                    @error('website') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Facebook</label>
                    <input type="url" class="form-control" wire:model="facebookUrl">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Instagram</label>
                    <input type="url" class="form-control" wire:model="instagramUrl">
                </div>
                <div class="col-md-4">
                    <label class="form-label">X (Twitter)</label>
                    <input type="url" class="form-control" wire:model="xUrl">
                </div>
                <div class="col-md-4">
                    <label class="form-label">TikTok</label>
                    <input type="url" class="form-control" wire:model="tiktokUrl">
                </div>
                <div class="col-md-4">
                    <label class="form-label">LinkedIn</label>
                    <input type="url" class="form-control" wire:model="linkedinUrl">
                </div>
            </div>

            <div>
                <label class="form-label">Description</label>
                <textarea class="form-control" rows="4" wire:model="description"></textarea>
                @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div>
                <x-action-button type="submit" icon="bi bi-sliders" wire-target="save" loading-text="Saving settings...">
                    Save Settings
                </x-action-button>
            </div>
        </form>
    </div>
</div>
