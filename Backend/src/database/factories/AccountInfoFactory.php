<?php

namespace Database\Factories;

use App\Models\AccountInfo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AccountInfo>
 */
class AccountInfoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'activation_code' => fake()->biasedNumberBetween(100000, 999999),
            'account_status' => 'Activa',
            'failed_login_attempts' => 0,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'activation_code' => null,
        ]);
    }
}
