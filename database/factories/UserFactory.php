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

        $mobile = '0939'.rand(1111111, 9999999);

        return [
            'name' => fake()->name(),fake(),
            'email' => null,
            'email_verified_at' => now(),
            'mobile' => $mobile,
            'status' => 1,
            'code_verify' => 1,
            'world_id' => 27,
            'role_id' => 1,
            'total_debt' => 0,
            'token_mobile' => 0,
            'image' => 0,
            'password' => Hash::make($mobile),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        // return $this->state(fn (array $attributes) => [
        //     'email_verified_at' => null,
        // ]);
    }
}
