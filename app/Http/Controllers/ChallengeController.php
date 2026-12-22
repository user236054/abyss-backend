<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class ChallengeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function generate_challenge()
    {
        $challenge = strtoupper('abyss-auth-'.base64_encode(random_bytes(100)));
        $challengeId = Str::uuid()->toString();
        $expiresAt = now()->addMinutes(5);

        Cache::put("challenge_id:{$challengeId}", $challenge, $expiresAt);

        return response()->json([
            'message' => 'challenge généré avec succès',
            'challenge' => $challenge,
            'challenge_id' => $challengeId,
            'expires_in' => 300,
            'expires_at' => $expiresAt->toISOString(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function verifie_challenge(Request $request, string $id)
    {
        $get_challenge_signed = $request->all();
        dd($get_challenge_signed);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
