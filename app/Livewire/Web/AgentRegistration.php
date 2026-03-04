<?php

namespace App\Livewire\Web;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class AgentRegistration extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register(WalletService $walletService): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => UserStatus::Active,
        ]);
        $user->syncRoles([UserRole::Agent->value]);

        $walletService->getOrCreateWallet($user);

        session()->flash('status', 'Agent account created successfully. You can now log in.');
        $this->reset(['name', 'email', 'password', 'password_confirmation']);
    }

    public function render()
    {
        return view('livewire.web.agent-registration')->layout('layouts.app');
    }
}
