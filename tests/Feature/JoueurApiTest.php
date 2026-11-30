<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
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

    public function test_un_visiteur_peut_creer_un_compte(): void
    {
        $this->postJson('/api/joueurs', [
            'username' => 'Nouveau',
            'email' => 'nouveau@example.test',
            'password' => 'motdepasse',
        ])->assertCreated()->assertJsonPath('data.username', 'Nouveau');

        $this->assertDatabaseHas('users', ['email' => 'nouveau@example.test']);
    }

    public function test_une_creation_de_compte_invalide_retourne_422(): void
    {
        $this->postJson('/api/joueurs', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['username', 'email', 'password']);
    }

    public function test_un_joueur_absent_retourne_404(): void
    {
        $this->getJson('/api/joueurs/999')
            ->assertNotFound();
    }

    public function test_le_proprietaire_modifie_son_nom_et_son_courriel(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->patchJson("/api/joueurs/{$user->id}", [
            'username' => 'NouveauNom',
            'email' => 'nouveau@example.test',
        ])->assertOk()->assertJsonPath('data.username', 'NouveauNom');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'username' => 'NouveauNom',
            'email' => 'nouveau@example.test',
        ]);
    }

    public function test_la_modification_partielle_conserve_les_autres_champs(): void
    {
        $user = User::factory()->create(['username' => 'AncienNom']);
        Sanctum::actingAs($user);

        $this->patchJson("/api/joueurs/{$user->id}", [
            'email' => 'nouveau@example.test',
        ])->assertOk()->assertJsonPath('data.username', 'AncienNom');
    }

    public function test_garder_son_propre_courriel_est_permis(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->patchJson("/api/joueurs/{$user->id}", [
            'username' => $user->username,
            'email' => $user->email,
        ])->assertOk();
    }

    public function test_un_courriel_deja_utilise_retourne_422(): void
    {
        $other = User::factory()->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->patchJson("/api/joueurs/{$user->id}", [
            'username' => $other->username,
            'email' => $other->email,
        ])->assertUnprocessable()->assertJsonValidationErrors(['username', 'email']);
    }

    public function test_un_courriel_invalide_retourne_422(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->patchJson("/api/joueurs/{$user->id}", [
            'email' => 'pas-un-courriel',
        ])->assertUnprocessable()->assertJsonValidationErrors(['email']);
    }

    public function test_modifier_sans_jeton_retourne_401(): void
    {
        $user = User::factory()->create();

        $this->patchJson("/api/joueurs/{$user->id}", ['username' => 'Pirate'])
            ->assertUnauthorized();
    }

    public function test_modifier_un_autre_joueur_retourne_403(): void
    {
        $other = User::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/joueurs/{$other->id}", ['username' => 'Pirate'])
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['username' => 'Pirate']);
    }

    public function test_le_responsable_modifie_un_autre_joueur(): void
    {
        $joueur = User::factory()->create();
        Sanctum::actingAs(User::factory()->create(['role' => User::ROLE_MANAGER]));

        $this->patchJson("/api/joueurs/{$joueur->id}", ['username' => 'NomCorrige'])
            ->assertOk()
            ->assertJsonPath('data.username', 'NomCorrige');

        $this->assertDatabaseHas('users', ['id' => $joueur->id, 'username' => 'NomCorrige']);
    }

    public function test_modifier_un_joueur_absent_retourne_404(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson('/api/joueurs/999', ['username' => 'Fantome'])
            ->assertNotFound();
    }
}