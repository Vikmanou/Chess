<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlayerSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_at_most_eight_ranked_public_profile_links(): void
    {
        for ($i = 0; $i < 12; $i++) {
            User::factory()->create(['username' => 'ChessPlayer'.$i, 'elo' => 1000 + $i * 100]);
        }
        User::factory()->create(['username' => 'Unrelated', 'elo' => 3000]);

        $response = $this->getJson(route('recherche.joueurs', ['q' => 'Chess']))
            ->assertOk()->assertJsonCount(8, 'data');

        $players = User::where('username', 'like', '%Chess%')->orderByDesc('elo')->limit(8)->get();
        foreach ($response->json('data') as $index => $item) {
            $this->assertSame(['id', 'label', 'url'], array_keys($item));
            $this->assertSame($players[$index]->id, $item['id']);
            $this->assertStringContainsString($players[$index]->username, $item['label']);
            $this->get($item['url'])->assertOk();
        }
        $response->assertDontSee('email')->assertDontSee('password')->assertDontSee('remember_token');
    }

    public function test_search_filters_by_elo_range_and_accepts_zero_as_a_bound(): void
    {
        User::factory()->create(['username' => 'ChessBeginner', 'elo' => 900]);
        $match = User::factory()->create(['username' => 'ChessClub', 'elo' => 1200]);
        User::factory()->create(['username' => 'ChessMaster', 'elo' => 2400]);

        $this->getJson(route('recherche.joueurs', ['q' => 'Chess', 'elo_min' => 1000, 'elo_max' => 1500]))
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $match->id);
        $this->getJson(route('recherche.joueurs', ['q' => 'Chess', 'elo_min' => 0, 'elo_max' => 0]))
            ->assertOk()->assertExactJson(['data' => []]);
    }

    public function test_search_rejects_invalid_terms_and_ranges(): void
    {
        foreach (['', 'a', str_repeat('a', 51), ['invalid']] as $term) {
            $this->getJson(route('recherche.joueurs', ['q' => $term]))->assertUnprocessable()->assertJsonValidationErrors('q');
        }
        foreach ([['elo_min' => -1], ['elo_max' => 32768], ['elo_min' => 'bad'], ['elo_max' => 1200.5], ['elo_min' => 1500, 'elo_max' => 1000]] as $range) {
            $this->getJson(route('recherche.joueurs', ['q' => 'Chess', ...$range]))->assertUnprocessable();
        }
    }

    public function test_no_match_returns_an_empty_json_array_and_does_not_search_private_email(): void
    {
        User::factory()->create(['username' => 'ChessPlayer', 'email' => 'private@example.test']);
        $this->getJson(route('recherche.joueurs', ['q' => 'private']))->assertOk()->assertExactJson(['data' => []]);
    }

    public function test_ranked_pagination_and_detail_links_remain_available_without_javascript(): void
    {
        User::factory()->count(12)->create();
        $leader = User::orderByDesc('elo')->orderBy('id')->first();
        $this->get(route('joueurs.index'))->assertOk()
            ->assertSee(route('joueurs.show', $leader), false)->assertSee('page=2', false)
            ->assertSee('js/recherche.js')->assertSee('css/app.css');
        $this->get(route('joueurs.index', ['page' => 2]))->assertOk();
    }
}
