<?php

namespace Database\Factories;

use App\Models\Call;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Call>
 */
class CallFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'conversation_id' => Conversation::factory(),
            'caller_id' => User::factory(),
            'receiver_id' => User::factory(),
            'type' => fake()->randomElement([Call::TYPE_AUDIO, Call::TYPE_VIDEO]),
            'status' => Call::STATUS_RINGING,
            'answered_at' => null,
            'ended_at' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Call::STATUS_ACTIVE,
            'answered_at' => now(),
        ]);
    }

    public function ended(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Call::STATUS_ENDED,
            'answered_at' => now()->subMinutes(2),
            'ended_at' => now(),
        ]);
    }
}
