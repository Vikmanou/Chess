<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FavoriteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_liste_est_paginee(): void
    {
        Favorite::factory()->create(['note' => 'Partie favori']);

        $this->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.note', 'Partie favori')
            ->assertJsonStructure(['links', 'meta']);
    }

    public function test_un_favori_absent_retourne_404(): void
    {
        $this->getJson('/api/favorites/999')
            ->assertNotFound();
    }

    public function test_un_visiteur_ne_peut_pas_modifier_un_favori(): void
    {
        $favorite = Favorite::factory()->create(['note' => 'Note initiale']);

        $this->putJson("/api/favorites/{$favorite->id}", [
            'note' => 'Note modifiée',
        ])->assertUnauthorized();

        $this->assertDatabaseHas('favorites', [
            'id' => $favorite->id,
            'note' => 'Note initiale',
        ]);
    }

    public function test_le_proprietaire_peut_modifier_son_favori(): void
    {
        $user = User::factory()->create();
        $favorite = Favorite::factory()->for($user)->create();
        Sanctum::actingAs($user);

        $this->putJson("/api/favorites/{$favorite->id}", [
            'note' => 'Note modifiée',
        ])->assertOk()->assertJsonPath('data.note', 'Note modifiée');

        $this->assertDatabaseHas('favorites', [
            'id' => $favorite->id,
            'note' => 'Note modifiée',
        ]);
    }

    public function test_un_autre_compte_ne_peut_pas_modifier_le_favori(): void
    {
        $favorite = Favorite::factory()->create(['note' => 'Note initiale']);
        Sanctum::actingAs(User::factory()->create());

        $this->putJson("/api/favorites/{$favorite->id}", [
            'note' => 'Note modifiée',
        ])->assertForbidden();

        $this->assertDatabaseHas('favorites', [
            'id' => $favorite->id,
            'note' => 'Note initiale',
        ]);
    }

    public function test_la_creation_utilise_le_compte_connecte(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $other = User::factory()->create();
        $game = Game::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/favorites', [
            'game_id' => $game->id,
            'note' => 'Créé par API',
            'user_id' => $other->id,
        ])->assertStatus(201)
            ->assertJsonPath('data.note', 'Créé par API');

        $this->assertDatabaseHas('favorites', [
            'game_id' => $game->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_le_proprietaire_peut_supprimer_son_favori(): void
    {
        $user = User::factory()->create();
        $favorite = Favorite::factory()->for($user)->create();
        Sanctum::actingAs($user);

        $this->deleteJson("/api/favorites/{$favorite->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('favorites', ['id' => $favorite->id]);
    }

    public function test_une_creation_invalide_retourne_422(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => User::ROLE_MEMBER]));

        $this->postJson('/api/favorites', [
            'game_id' => 999,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['game_id']);

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_une_creation_sans_jeton_retourne_401(): void
    {
        $game = Game::factory()->create();

        $this->postJson('/api/favorites', [
            'game_id' => $game->id,
        ])->assertUnauthorized();

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_la_connexion_retourne_un_jeton(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk()->assertJsonStructure(['token']);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'mauvais',
        ])->assertStatus(422);
    }
}
