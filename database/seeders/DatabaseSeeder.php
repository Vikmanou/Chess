<?php

namespace Database\Seeders;

use App\Models\EloHistory;
use App\Models\Favorite;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $magnus = User::factory()->create([
            'username' => 'MagnusFan21',
            'email' => 'magnus@example.test',
            'elo' => 2150,
        ]);

        $joueurs = User::factory()->count(14)->create();

        foreach ($joueurs as $joueur) {
            $partie = Game::factory()->create([
                'white_player_id' => $joueur->id,
                'black_player_id' => $magnus->id,
            ]);

            EloHistory::factory()->create([
                'user_id' => $joueur->id,
                'game_id' => $partie->id,
                'elo_before' => $joueur->elo - 12,
                'elo_after' => $joueur->elo,
            ]);
        }

        Game::factory()->enCours()->create([
            'white_player_id' => $magnus->id,
            'black_player_id' => $joueurs->first()->id,
        ]);

        Favorite::factory()->create([
            'user_id' => $magnus->id,
            'game_id' => $partie->id,
            'note' => 'wow',
        ]);

        User::factory()->create([
            'username' => 'NouveauJoueur',
            'email' => 'nouveau@example.test',
            'elo' => 1200,
        ]);

        User::factory()->create([
            'username' => 'admin',
            'email' => 'admin@admin.admin',
            'password' => 'admin',
            'role' => User::ROLE_MANAGER,
        ]);
    }
}