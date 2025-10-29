<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $email = $this->faker->unique()->safeEmail();
        $avatar = 'https://i.pravatar.cc/150?u='.$email;

        return [
            'name' => fake()->name(),
            'email' => $email,
            'phone' => fake()->phoneNumber(),
            'avatar_url' => $avatar,
            'role' => fake()->randomElement(['Marketing', 'Front-end Developer', 'Back-end Developer', 'Project Manager', 'Designer']),
            'pro' => fake()->boolean(),
            'order' => 1,
            'email_verified_at' => now(),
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
}
