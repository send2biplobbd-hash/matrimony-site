<?php

namespace Database\Factories;

use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MembershipPayment>
 */
class MembershipPaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $plan = fake()->randomElement(['monthly', 'quarterly']);

        return [
            'user_id' => User::factory(),
            'plan' => $plan,
            'amount' => (int) config('matrimony.membership_plans.'.$plan.'.amount'),
            'method' => fake()->randomElement(['bkash', 'nagad', 'rocket']),
            'sender_number' => '01'.fake()->numberBetween(3, 9).fake()->numerify('########'),
            'transaction_id' => strtoupper(fake()->unique()->bothify('TXN####??##')),
            'status' => MembershipPayment::STATUS_PENDING,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => MembershipPayment::STATUS_APPROVED,
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => MembershipPayment::STATUS_REJECTED,
            'reviewed_at' => now(),
        ]);
    }
}
