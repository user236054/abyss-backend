<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->gpgHome = sys_get_temp_dir().DIRECTORY_SEPARATOR.'abyss-test-gpg-'.bin2hex(random_bytes(12));
    mkdir($this->gpgHome, 0700);

    $keygen = new Process([
        'gpg',
        '--batch',
        '--pinentry-mode',
        'loopback',
        '--passphrase',
        '',
        '--homedir',
        $this->gpgHome,
        '--quick-generate-key',
        'Abyss Test',
        'ed25519',
        'sign',
        '1d',
    ]);
    $keygen->setTimeout(30);
    $keygen->mustRun();

    $keyList = new Process([
        'gpg',
        '--batch',
        '--homedir',
        $this->gpgHome,
        '--with-colons',
        '--fingerprint',
        '--list-keys',
    ]);
    $keyList->mustRun();
    preg_match('/^fpr:::::::::([A-F0-9]+):/m', $keyList->getOutput(), $matches);
    $this->fingerprint = $matches[1];

    $publicKey = new Process([
        'gpg',
        '--batch',
        '--homedir',
        $this->gpgHome,
        '--armor',
        '--export',
        $this->fingerprint,
    ]);
    $publicKey->mustRun();

    $this->user = User::create([
        'pseudo' => 'Abyss Test',
        'public_key' => $publicKey->getOutput(),
        'fingerprint' => $this->fingerprint,
    ]);
});

afterEach(function () {
    File::deleteDirectory($this->gpgHome);
});

function signAuthChallenge(string $home, string $fingerprint, string $challenge): string
{
    $process = new Process([
        'gpg',
        '--batch',
        '--no-tty',
        '--homedir',
        $home,
        '--armor',
        '--local-user',
        $fingerprint,
        '--clearsign',
    ]);
    $process->setInput($challenge."\n");
    $process->setTimeout(15);
    $process->mustRun();

    return $process->getOutput();
}

it('logs in only after gpg verifies the challenge with the registered public key', function () {
    $challengeResponse = $this->getJson('/api/generate-challenge')
        ->assertOk()
        ->assertJsonStructure(['challenge', 'challenge_id', 'expires_at', 'expires_in']);
    $challengeResponse->assertJsonPath('expires_in', 300);
    $challenge = $challengeResponse->json('challenge');
    $signedMessage = signAuthChallenge($this->gpgHome, $this->fingerprint, $challenge);

    $payload = [
        'challenge_id' => $challengeResponse->json('challenge_id'),
        'signed_message' => $signedMessage,
    ];

    $this->postJson('/api/login', $payload)
        ->assertOk()
        ->assertJsonPath('pseudo', 'Abyss Test')
        ->assertJsonStructure(['token']);

    $this->postJson('/api/login', $payload)
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Challenge invalide ou expiré. Tire une nouvelle pièce.');
});

it('rejects a valid gpg signature over a different challenge', function () {
    $challengeResponse = $this->getJson('/api/generate-challenge')->assertOk();
    $signedMessage = signAuthChallenge($this->gpgHome, $this->fingerprint, 'abyss-auth-not-the-issued-challenge');

    $this->postJson('/api/login', [
        'challenge_id' => $challengeResponse->json('challenge_id'),
        'signed_message' => $signedMessage,
    ])
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Signature invalide ou refusée. Vérifie la pièce signée puis réessaie.');
});

it('rejects a clear-signed message altered after signing', function () {
    $challengeResponse = $this->getJson('/api/generate-challenge')->assertOk();
    $challenge = $challengeResponse->json('challenge');
    $signedMessage = signAuthChallenge($this->gpgHome, $this->fingerprint, $challenge);
    $signedMessage = preg_replace('/'.preg_quote($challenge, '/').'/', $challenge.'-altered', $signedMessage, 1);

    $this->postJson('/api/login', [
        'challenge_id' => $challengeResponse->json('challenge_id'),
        'signed_message' => $signedMessage,
    ])
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Signature invalide ou refusée. Vérifie la pièce signée puis réessaie.');
});

it('rejects an expired challenge', function () {
    $challengeResponse = $this->getJson('/api/generate-challenge')->assertOk();
    $signedMessage = signAuthChallenge($this->gpgHome, $this->fingerprint, $challengeResponse->json('challenge'));
    Cache::put(
        'challenge_id:'.$challengeResponse->json('challenge_id'),
        $challengeResponse->json('challenge'),
        now()->subSecond(),
    );

    $this->postJson('/api/login', [
        'challenge_id' => $challengeResponse->json('challenge_id'),
        'signed_message' => $signedMessage,
    ])
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Challenge invalide ou expiré. Tire une nouvelle pièce.');
});
