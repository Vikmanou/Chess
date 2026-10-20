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
        $eloAvant = fake()->numberBetween(800, 2400);

        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'elo_before' => $eloAvant,
            'elo_after' => $eloAvant + fake()->numberBetween(-20, 20),
        ];
    }
}