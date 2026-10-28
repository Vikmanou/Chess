<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class ProfileImageTest extends TestCase
{
    use RefreshDatabase;

    private function image(): UploadedFile
    {
        // A real PNG works without requiring GD in the course's Docker image.
        return UploadedFile::fake()->createWithContent('avatar.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='
        ));
    }

    private function upload(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'chess-upload-');
        file_put_contents($path, $content);
        $this->beforeApplicationDestroyed(fn () => unlink($path));

        return new UploadedFile($path, $name, null, null, true);
    }

    public function test_creation_stores_an_optional_image_and_displays_it_on_the_profile_and_edit_page(): void
    {
        Storage::fake('public');

        $response = $this->post(route('joueurs.store'), [
            'username' => 'ChessPlayer',
            'email' => 'player@example.test',
            'password' => 'password',
            'image' => $this->image(),
        ]);

        $joueur = User::firstOrFail();
        $response->assertRedirect(route('joueurs.show', $joueur));
        Storage::disk('public')->assertExists($joueur->image_path);
        $this->assertStringStartsWith('joueurs/', $joueur->image_path);
        $this->get(route('joueurs.show', $joueur))->assertSee(Storage::disk('public')->url($joueur->image_path));
        $this->get(route('joueurs.edit', $joueur))->assertSee(Storage::disk('public')->url($joueur->image_path));
    }

    public function test_creation_without_an_image_keeps_the_existing_account_defaults(): void
    {
        $this->post(route('joueurs.store'), [
            'username' => 'ChessPlayer', 'email' => 'player@example.test', 'password' => 'password',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['username' => 'ChessPlayer', 'image_path' => null, 'elo' => 1200]);
    }

    public function test_update_preserves_the_image_without_an_upload_and_removes_it_after_replacement(): void
    {
        Storage::fake('public');
        $oldPath = $this->image()->store('joueurs', 'public');
        $joueur = User::factory()->create(['image_path' => $oldPath]);
        $data = ['username' => 'UpdatedPlayer', 'email' => $joueur->email];

        $this->patch(route('joueurs.update', $joueur), $data)->assertSessionHasNoErrors();
        $this->assertSame($oldPath, $joueur->fresh()->image_path);
        Storage::disk('public')->assertExists($oldPath);

        $this->patch(route('joueurs.update', $joueur), [...$data, 'image' => $this->image()])
            ->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($joueur->fresh()->image_path);
    }

    public function test_invalid_and_oversized_files_are_rejected_on_creation_and_update(): void
    {
        Storage::fake('public');
        $oldPath = $this->image()->store('joueurs', 'public');
        $joueur = User::factory()->create(['image_path' => $oldPath]);
        $invalidFiles = [
            $this->upload('fake.png', 'This is not an image.'),
            $this->upload('avatar.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
            $this->image()->size(2049),
        ];

        foreach ($invalidFiles as $image) {
            $this->post(route('joueurs.store'), [
                'username' => 'NewPlayer', 'email' => 'new@example.test', 'password' => 'password', 'image' => $image,
            ])->assertSessionHasErrors('image');
            $this->patch(route('joueurs.update', $joueur), [
                'username' => $joueur->username, 'email' => $joueur->email, 'image' => $image,
            ])->assertSessionHasErrors('image');
        }

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($oldPath, $joueur->fresh()->image_path);
        Storage::disk('public')->assertExists($oldPath);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_image_deletion_only_removes_the_file_and_path_even_for_a_player_with_games(): void
    {
        Storage::fake('public');
        $path = $this->image()->store('joueurs', 'public');
        $joueur = User::factory()->create(['image_path' => $path]);
        Game::factory()->create(['white_player_id' => $joueur->id]);
        $attributes = $joueur->getAttributes();

        $this->delete(route('joueurs.image.destroy', $joueur))
            ->assertRedirect(route('joueurs.edit', $joueur));

        Storage::disk('public')->assertMissing($path);
        $this->assertNull($joueur->fresh()->image_path);
        foreach (['username', 'email', 'password', 'elo'] as $key) {
            $this->assertSame($attributes[$key], $joueur->fresh()->getRawOriginal($key));
        }
        $this->assertDatabaseCount('games', 1);
        $this->delete(route('joueurs.image.destroy', $joueur))->assertSessionHasNoErrors();
    }

    public function test_account_deletion_cleans_up_the_image_but_a_refused_deletion_preserves_it(): void
    {
        Storage::fake('public');
        $path = $this->image()->store('joueurs', 'public');
        $joueur = User::factory()->create(['image_path' => $path]);
        $game = Game::factory()->create(['white_player_id' => $joueur->id]);

        $this->delete(route('joueurs.destroy', $joueur))->assertRedirect(route('joueurs.show', $joueur));
        Storage::disk('public')->assertExists($path);
        $this->assertModelExists($joueur);

        $game->delete();
        $this->delete(route('joueurs.destroy', $joueur))->assertRedirect(route('joueurs.index'));
        Storage::disk('public')->assertMissing($path);
        $this->assertModelMissing($joueur);
    }

    public function test_a_failed_creation_cleans_up_the_new_upload(): void
    {
        Storage::fake('public');
        User::creating(fn () => throw new RuntimeException('Database write failed'));
        $this->withoutExceptionHandling();

        try {
            $this->post(route('joueurs.store'), [
                'username' => 'ChessPlayer', 'email' => 'player@example.test',
                'password' => 'password', 'image' => $this->image(),
            ]);
            $this->fail('Expected the database write to fail.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Database write failed', $exception->getMessage());
            $this->assertSame([], Storage::disk('public')->allFiles());
        } finally {
            User::flushEventListeners();
        }
    }

    public function test_a_failed_update_keeps_the_old_image_and_cleans_up_the_new_upload(): void
    {
        Storage::fake('public');
        $oldPath = $this->image()->store('joueurs', 'public');
        $joueur = User::factory()->create(['image_path' => $oldPath]);
        User::updating(fn () => throw new RuntimeException('Database write failed'));
        $this->withoutExceptionHandling();

        try {
            $this->patch(route('joueurs.update', $joueur), [
                'username' => $joueur->username, 'email' => $joueur->email, 'image' => $this->image(),
            ]);
            $this->fail('Expected the database write to fail.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Database write failed', $exception->getMessage());
            $this->assertSame([$oldPath], Storage::disk('public')->allFiles());
            $this->assertSame($oldPath, $joueur->fresh()->image_path);
        } finally {
            User::flushEventListeners();
        }
    }
}
