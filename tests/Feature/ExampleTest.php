<?php

namespace Tests\Feature;

use App\Services\NeocitiesStorage;
use App\Models\User;
use App\Services\FirebaseIdTokenVerifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_public_uploads_use_the_application_image_proxy(): void
    {
        $url = app(NeocitiesStorage::class)->publicUrl('products/example.jpg');

        $this->assertSame(route('files.public', ['path' => 'products/example.jpg']), $url);
    }

    public function test_existing_laravel_account_can_be_linked_to_its_firebase_identity(): void
    {
        $user = User::factory()->create(['email' => 'legacy@example.com', 'role' => 'admin']);
        $verifier = Mockery::mock(FirebaseIdTokenVerifier::class);
        $verifier->shouldReceive('verify')->once()->with('valid-firebase-token')->andReturn([
            'sub' => 'firebase-user-123',
            'email' => 'legacy@example.com',
            'email_verified' => false,
        ]);
        $this->app->instance(FirebaseIdTokenVerifier::class, $verifier);

        $this->actingAs($user)
            ->postJson(route('firebase.link'), ['id_token' => 'valid-firebase-token'])
            ->assertOk()
            ->assertJsonPath('profile.uid', 'firebase-user-123');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'firebase_uid' => 'firebase-user-123']);
    }
}
