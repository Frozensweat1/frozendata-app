<?php

namespace App\Livewire\Admin;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class SettingsManagement extends Component
{
    use WithFileUploads;

    public ?int $settingsId = null;

    public ?TemporaryUploadedFile $logo = null;

    public ?string $currentLogoPath = null;

    public string $appName = '';

    public string $currency = 'GHS';

    public string $slogan = '';

    public string $customerCareContact = '';

    public string $supportEmail = '';

    public string $whatsapp = '';

    public string $website = '';

    public string $facebookUrl = '';

    public string $instagramUrl = '';

    public string $xUrl = '';

    public string $tiktokUrl = '';

    public string $linkedinUrl = '';

    public string $description = '';

    public function mount(): void
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);

        $settings = AppSetting::query()->first();
        if (! $settings instanceof AppSetting) {
            return;
        }

        $this->settingsId = $settings->id;
        $this->currentLogoPath = $settings->logo_path;
        $this->appName = (string) $settings->app_name;
        $this->currency = (string) $settings->currency;
        $this->slogan = (string) $settings->slogan;
        $this->customerCareContact = (string) $settings->customer_care_contact;
        $this->supportEmail = (string) $settings->support_email;
        $this->whatsapp = (string) $settings->whatsapp;
        $this->website = (string) $settings->website;
        $this->facebookUrl = (string) $settings->facebook_url;
        $this->instagramUrl = (string) $settings->instagram_url;
        $this->xUrl = (string) $settings->x_url;
        $this->tiktokUrl = (string) $settings->tiktok_url;
        $this->linkedinUrl = (string) $settings->linkedin_url;
        $this->description = (string) $settings->description;
    }

    public function save(): void
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);

        $validated = $this->validate([
            'logo' => ['nullable', 'image', 'max:2048'],
            'appName' => ['required', 'string', 'max:120'],
            'currency' => ['required', 'string', 'size:3'],
            'slogan' => ['nullable', 'string', 'max:255'],
            'customerCareContact' => ['nullable', 'string', 'max:120'],
            'supportEmail' => ['nullable', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:120'],
            'website' => ['nullable', 'url', 'max:190'],
            'facebookUrl' => ['nullable', 'url', 'max:190'],
            'instagramUrl' => ['nullable', 'url', 'max:190'],
            'xUrl' => ['nullable', 'url', 'max:190'],
            'tiktokUrl' => ['nullable', 'url', 'max:190'],
            'linkedinUrl' => ['nullable', 'url', 'max:190'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $settings = AppSetting::query()->firstOrNew([
            'id' => $this->settingsId,
        ]);

        $settings->fill([
            'app_name' => $validated['appName'],
            'currency' => strtoupper($validated['currency']),
            'slogan' => $validated['slogan'],
            'customer_care_contact' => $validated['customerCareContact'],
            'support_email' => $validated['supportEmail'],
            'whatsapp' => $validated['whatsapp'],
            'website' => $validated['website'],
            'facebook_url' => $validated['facebookUrl'],
            'instagram_url' => $validated['instagramUrl'],
            'x_url' => $validated['xUrl'],
            'tiktok_url' => $validated['tiktokUrl'],
            'linkedin_url' => $validated['linkedinUrl'],
            'description' => $validated['description'],
        ]);

        if ($this->logo instanceof TemporaryUploadedFile) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }

            $settings->logo_path = $this->logo->store('settings', 'public');
        }

        $settings->save();

        $this->settingsId = $settings->id;
        $this->currentLogoPath = $settings->logo_path;
        $this->logo = null;

        session()->flash('status', 'Settings updated successfully.');
    }

    public function render()
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);

        return view('livewire.admin.settings-management')->layout('layouts.app');
    }
}
