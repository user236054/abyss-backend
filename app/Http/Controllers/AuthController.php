<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use App\Services\OpenPgpSignedChallengeVerifier;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request, OpenPgpSignedChallengeVerifier $verifier)
    {
        $validated = Validator::make($request->all(), [
            'challenge_id' => ['required', 'uuid'],
            'signed_message' => ['required', 'string', 'max:20000'],
        ])->validate();

        $challenge = Cache::pull("challenge_id:{$validated['challenge_id']}");

        if (! is_string($challenge)) {
            return response()->json(['message' => 'Challenge invalide ou expiré. Tire une nouvelle pièce.'], 401);
        }

        $fingerprint = $verifier->fingerprintFromSignedMessage($validated['signed_message']);
        $user = $fingerprint
            ? User::whereRaw('UPPER(fingerprint) = ?', [$fingerprint])->first()
            : null;

        if (! $user || ! $verifier->verify($user, $validated['signed_message'], $challenge)) {
            return response()->json(['message' => 'Signature invalide ou refusée. Vérifie la pièce signée puis réessaie.'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie.',
            'pseudo' => $user->pseudo,
            'token' => $token,
        ]);
    }



    public function logout(Request $request, User $user) {

    $request->user()->currentAccessToken()->delete();

    return response()->json([
    'message' => 'Déconnexion réussie'
    ], 200);
    

    
    }

    }

