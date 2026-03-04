<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    public function configure(): static
    {
        return $this->afterCreating(function (User $user): void {
            $roleName = UserRole::Visitor->value;
            Role::findOrCreate($roleName);

            if (! $user->hasRole($roleName)) {
                $user->assignRole($roleName);
            }
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'status' => UserStatus::Active,
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->afterCreating(function (User $user): void {
            Role::findOrCreate(UserRole::Admin->value);
            $user->syncRoles([UserRole::Admin->value]);
        });
    }

    public function agent(): static
    {
        return $this->afterCreating(function (User $user): void {
            Role::findOrCreate(UserRole::Agent->value);
            $user->syncRoles([UserRole::Agent->value]);
            $user->wallet()->firstOrCreate(
                ['user_id' => $user->id],
                ['balance' => 0]
            );
        });
    }
}
