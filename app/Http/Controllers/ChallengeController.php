<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Ramsey\Uuid\Generator\RandomBytesGenerator;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use function Laravel\Prompts\clear;
use function Pest\Laravel\delete;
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

    //Generer le nombre aléatoire cryptographiquement impossible à déviner
     $challenge = random_bytes(100);
     //J'utilise base64_encode pour transformer $challenge en donnée facilement transportable
     $challenge_decoded = base64_encode($challenge);
     $challenge_custom = strtoupper("abyss-auth-$challenge_decoded");
     //dd($challenge_custom);

     //Generer le challenge_id
     $challenge_id = Str::uuid()->toString();
     //dd($challenge_id);

     $challenge_key = "challenge_id:{$challenge_id}";
    // dd($challenge_key);

     //Le serveur stocke le challenge en cache
     Cache::put($challenge_key, $challenge_custom, now()->addMinutes(10));

     if (Cache::has($challenge_key)) {
     $cache = Cache::get($challenge_key);
     
}


    
     //Pour vider les données brutes du challenge une fois celui-ci généré
     $challenge = null;
     //dd($challenge);
     return response()->json([
     'message' => 'challenge généré avec succès',
     'challenge' =>$challenge_custom,
     'challenge_id' => $challenge_id,

     ], 200);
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
