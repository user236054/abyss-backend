<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Ramsey\Uuid\Generator\RandomBytesGenerator;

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

     return response()->json([
     'message' => 'challenge généré avec succès',
     'challenge' =>$challenge_decoded,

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
