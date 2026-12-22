<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;

class OpenPgpSignedChallengeVerifier
{
    public function verify(User $user, string $signedMessage, string $challenge): bool
    {
        $signatureFingerprint = $this->fingerprintFromSignedMessage($signedMessage);

        if (! $signatureFingerprint || ! hash_equals(strtoupper($user->fingerprint), $signatureFingerprint)) {
            return false;
        }

        $home = sys_get_temp_dir().DIRECTORY_SEPARATOR.'abyss-openpgp-'.bin2hex(random_bytes(16));

        if (! mkdir($home, 0700)) {
            throw new RuntimeException('Impossible de préparer la vérification OpenPGP.');
        }

        try {
            $publicKeyPath = $home.DIRECTORY_SEPARATOR.'public-key.asc';

            if (file_put_contents($publicKeyPath, $user->public_key, LOCK_EX) === false) {
                throw new RuntimeException('Impossible de préparer la clé publique enregistrée.');
            }

            chmod($publicKeyPath, 0600);

            $import = new Process(['gpg', '--batch', '--no-tty', '--no-options', '--homedir', $home, '--import', $publicKeyPath]);
            $import->setTimeout(10);
            $import->run();

            if (! $import->isSuccessful()) {
                return false;
            }

            $verification = new Process([
                'gpg',
                '--batch',
                '--no-tty',
                '--no-options',
                '--no-auto-key-retrieve',
                '--no-autostart',
                '--homedir',
                $home,
                '--status-fd=2',
                '--decrypt',
            ]);
            $verification->setInput($signedMessage);
            $verification->setTimeout(10);
            $verification->run();

            if (! $verification->isSuccessful()
                || ! preg_match('/^\[GNUPG:\] VALIDSIG ([A-F0-9]+)\b/m', $verification->getErrorOutput(), $matches)) {
                return false;
            }

            $verifiedFingerprint = strtoupper($matches[1]);
            $verifiedText = $verification->getOutput();

            return hash_equals(strtoupper($user->fingerprint), $verifiedFingerprint)
                && ($verifiedText === $challenge."\n" || $verifiedText === $challenge);
        } finally {
            File::deleteDirectory($home);
        }
    }

    public function fingerprintFromSignedMessage(string $signedMessage): ?string
    {
        if (! preg_match('/\A-----BEGIN PGP SIGNED MESSAGE-----[\s\S]+?-----BEGIN PGP SIGNATURE-----[\s\S]+?-----END PGP SIGNATURE-----\s*\z/', $signedMessage, $matches)) {
            return null;
        }

        if (! preg_match('/-----BEGIN PGP SIGNATURE-----[\s\S]+?-----END PGP SIGNATURE-----/', $matches[0], $signatureMatch)) {
            return null;
        }

        try {
            $decoded = \OpenPGP::unarmor($signatureMatch[0], 'PGP SIGNATURE');

            if (! $decoded) {
                return null;
            }

            $message = \OpenPGP_Message::parse($decoded);

            foreach ($message->packets as $packet) {
                if (! $packet instanceof \OpenPGP_SignaturePacket) {
                    continue;
                }

                $subpackets = array_merge($packet->hashed_subpackets ?? [], $packet->unhashed_subpackets ?? []);

                foreach ($subpackets as $subpacket) {
                    if (($subpacket->tag ?? null) === 33 && ! empty($subpacket->data)) {
                        return strtoupper(bin2hex(substr($subpacket->data, 1)));
                    }
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }
}
