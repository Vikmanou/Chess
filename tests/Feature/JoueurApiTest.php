<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JoueurApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_liste_des_joueurs_est_triee_par_elo(): void
    {
        User::factory()->create(['username' => 'Debutant', 'elo' => 1000]);
        User::factory()->create(['username' => 'Expert', 'elo' => 2000]);

        $this->getJson('/api/joueurs')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.username', 'Expert')
            ->assertJsonMissingPath('data.0.email')
            ->assertJsonStructure(['links', 'meta']);
    }

    public function test_un_joueur_absent_retourne_404(): void
    {
        $this->getJson('/api/joueurs/999')
            ->assertNotFound();
    }
}
