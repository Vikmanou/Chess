<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_selection_is_saved_and_applied_to_subsequent_pages(): void
    {
        $joueur = User::factory()->create(['username' => 'NomConserve']);

        $this->from(route('joueurs.index'))->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('joueurs.index'))->assertSessionHas('locale', 'en');
        $this->get(route('joueurs.index'))->assertSee('lang="en"', false)->assertSee('Player leaderboard');
        $this->get(route('joueurs.edit', $joueur))->assertSee('Edit profile')->assertSee('NomConserve');
        $this->get('/')->assertSee('Chess and bots');
        $this->get('/recits')->assertSee('User stories');

        $this->post(route('locale.update'), ['locale' => 'fr'])->assertSessionHas('locale', 'fr');
        $this->get(route('joueurs.index'))->assertSee('lang="fr"', false)->assertSee('Classement des joueurs');
    }

    public function test_unsupported_locale_is_rejected_without_changing_the_session_choice(): void
    {
        $this->withSession(['locale' => 'fr'])->post(route('locale.update'), ['locale' => 'de'])
            ->assertSessionHasErrors('locale')->assertSessionHas('locale', 'fr');
    }

    public function test_invalid_session_locale_falls_back_to_french(): void
    {
        $this->withSession(['locale' => 'unsupported'])->get(route('joueurs.create'))
            ->assertSee('lang="fr"', false)->assertSee('Créer un compte');
    }

    public function test_translations_have_matching_keys_and_french_pagination_is_translated(): void
    {
        $this->assertSame(array_keys(require lang_path('fr/interface.php')), array_keys(require lang_path('en/interface.php')));
        User::factory()->count(12)->create();
        $this->withSession(['locale' => 'fr'])->get(route('joueurs.index'))
            ->assertSee('Suivant')->assertSee('Affichage de')->assertSee('résultats');
    }
}
