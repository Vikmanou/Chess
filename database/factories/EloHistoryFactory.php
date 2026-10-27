<?php

namespace Database\Factories;

use App\Models\EloHistory;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EloHistory>
 */
class EloHistoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'elo_before' => 1200,
            'elo_after' => fake()->numberBetween(1180, 1220),
        ];
    }
}