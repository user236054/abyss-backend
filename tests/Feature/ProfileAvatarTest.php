<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('updates the authenticated user profile and sanitizes its avatar', function () {
    Storage::fake('public');

    $user = User::create([
        'pseudo' => 'Profil Test',
        'public_key' => 'PUBLIC KEY',
        'fingerprint' => 'PROFILETEST',
    ]);
    Sanctum::actingAs($user);

    $image = UploadedFile::fake()->image('portrait.png', 100, 100);

    $response = $this->post('/api/profils', [
        'bio' => 'Une biographie.',
        'avatar' => $image,
    ], [
        'Accept' => 'application/json',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.bio', 'Une biographie.')
        ->assertJsonPath('data.avatar_url', fn ($url) => is_string($url));

    $avatar = $response->json('data.avatar');
    expect($avatar)->toBeString()->toStartWith('avatars/');
    Storage::disk('public')->assertExists($avatar);

    $this->post('/api/profils', [
        'bio' => 'Biographie mise à jour.',
        'avatar' => UploadedFile::fake()->image('portrait-2.jpg', 80, 80),
    ], [
        'Accept' => 'application/json',
    ])->assertCreated()
        ->assertJsonPath('data.bio', 'Biographie mise à jour.');

    $this->assertDatabaseHas('profils', [
        'user_id' => $user->id,
        'bio' => 'Biographie mise à jour.',
    ]);
});
