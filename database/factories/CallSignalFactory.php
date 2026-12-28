<?php

namespace Database\Factories;

use App\Models\Call;
use App\Models\CallSignal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CallSignal>
 */
class CallSignalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'call_id' => Call::factory(),
            'sender_id' => User::factory(),
            'type' => 'candidate',
            'payload' => ['candidate' => null],
        ];
    }
}
