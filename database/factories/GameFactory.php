<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    public function definition(): array
    {
        return [
            'black_player_id' => User::factory(),
            'white_player_id' => User::factory(),
            'started_at' => fake()->dateTimeBetween('-3 months', '-1 day'),
            'ended_at' => fn (array $attributes) => Carbon::parse($attributes['started_at'])
                ->addMinutes(fake()->numberBetween(5, 60)),
        ];
    }

    public function enCours(): static
    {
        return $this->state(fn () => [
            'started_at' => now(),
            'ended_at' => null,
        ]);
    }
}