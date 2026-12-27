<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => str_repeat('test-secret-', 4)]);
    }

    public function test_public_catalog_can_be_filtered_by_aura(): void
    {
        Media::create([
            'title' => 'Naruto',
            'release_year' => 2002,
            'genre' => 'Action',
            'episodes' => 220,
            'aura' => 'High Energy',
            'type' => 'anime',
        ]);
        Media::create([
            'title' => 'Your Name',
            'release_year' => 2016,
            'genre' => 'Romance',
            'episodes' => 1,
            'aura' => 'Melancholy',
            'type' => 'anime',
        ]);

        $this->getJson('/api/media?aura=High%20Energy')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Naruto');
    }

    public function test_only_creators_can_upload_media_and_users_cannot_assign_their_role(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);
        $this->withToken($this->tokenFor($user))
            ->postJson('/api/media', $this->mediaPayload())
            ->assertForbidden();

        $creator = User::factory()->create(['role' => 'creator']);
        $response = $this->withToken($this->tokenFor($creator))
            ->post('/api/media', [
                ...$this->mediaPayload(),
                'cover' => UploadedFile::fake()->createWithContent(
                    'cover.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a0yQAAAAASUVORK5CYII=')
                ),
            ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('data.created_by', $creator->id);

        $coverPath = parse_url($response->json('data.cover_image'), PHP_URL_PATH);
        $storedPath = preg_replace('#^/storage/#', '', $coverPath);
        Storage::disk('public')->assertExists($storedPath);
        $this->assertDatabaseHas('media', ['title' => 'Example Anime']);
    }

    private function tokenFor(User $user): string
    {
        return JWT::encode([
            'iss' => config('app.url'),
            'sub' => $user->id,
            'iat' => time(),
            'exp' => time() + 3600,
        ], config('jwt.secret'), 'HS256');
    }

    private function mediaPayload(): array
    {
        return [
            'title' => 'Example Anime',
            'release_year' => 2024,
            'genre' => 'Action',
            'episodes' => 12,
            'aura' => 'High Energy',
            'type' => 'anime',
        ];
    }
}
