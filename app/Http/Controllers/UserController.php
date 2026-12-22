<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use OpenPGP;
use OpenPGP_Message;
use OpenPGP_PublicKeyPacket;
use OpenPGP_UserIDPacket;
use OpenPGP_PublicSubkeyPacket;
use Illuminate\Support\Carbon;
use OpenPGP_SignaturePacket;
use OpenPGP_SignaturePacket_KeyExpirationTimePacket;
use Spatie\QueryBuilder\QueryBuilder;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$data = User::latest()->get();
        $data = QueryBuilder::for(User::class)->allowedFilters('pseudo')->get();
        //dd($data);
        $count = $data->count();
        return response()->json([
        'message' => 'Donnée retourné avec succès',
        'Nombre d\'utilisateur inscrit' => $count,
        'data' => UserResource::collection($data),
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        //Extraire l'email et le fingerprint dans une clé publique

         // Décodage du bloc ASCII Armor
        
        $unarmored = OpenPGP::unarmor($validated['public_key'], 'PGP PUBLIC KEY BLOCK');
        $message = OpenPGP_Message::parse($unarmored);

        $fingerprint = null;
        $pseudo = null;
        $keyTimestamp= null;
        $fingerprint_end_date = null;
    
        foreach ($message->packets as $packet) {
        // 1. Récupérer le fingerprint de la clé principale
        if ($packet instanceof OpenPGP_PublicKeyPacket && !($packet instanceof OpenPGP_PublicSubkeyPacket)) {
            $fingerprint = strtoupper($packet->fingerprint());
        }

        // 2. Récupérer le nom avant '<' ou '(' et nettoyer les espaces
        if ($packet instanceof OpenPGP_UserIDPacket && !$pseudo) {
            $name = preg_replace('/\s*(?:\([^)]*\))?\s*(?:<[^>]*>)?\s*$/', '', $packet->name);
            $pseudo = trim($name) ?: null;
        }
        // 3. Date d'expiration dans la signature de la clé principale
        if ($packet instanceof OpenPGP_SignaturePacket && $keyTimestamp && !$fingerprint_end_date) {
            // Vérifie les sous-paquets hachés (standard) et non hachés
            $subpackets = array_merge($packet->hashed_subpackets ?? [], $packet->unhashed_subpackets ?? []);

            foreach ($subpackets as $subpacket) {
                if ($subpacket instanceof OpenPGP_SignaturePacket_KeyExpirationTimePacket) {
                    // $subpacket->data contient la durée de validité en secondes (0 = n'expire jamais)
                    if ($subpacket->data > 0) {
                        $fingerprint_end_date = Carbon::createFromTimestamp($keyTimestamp + $subpacket->data);
                    }
                    break;
                }
    }
        }
        }
    
        $user = User::create([
        ...$validated,
        'pseudo' => $pseudo,
        'fingerprint' => $fingerprint,
        'fingerprint_end_date' => $fingerprint_end_date,
        ]);
        //dd($user);

        return response()->json([
        'message' => 'Utilisateur enregistré avec succès',
        'id' => $user->id,
        'pseudo' => $pseudo,
        'fingerprint' => $fingerprint,
        ], 201);

    }


    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return response()->json([
        'message' => 'User retournée avec succès',
        'topic' => new UserResource($user),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json([
        'message' => 'User supprimé avec succès',
        ]);
    }
}
