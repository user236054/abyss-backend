<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\ChallengeController;
Use OpenPGP;
use OpenPGP_Message;
use Illuminate\Support\Facades\Cache;


class AuthController extends Controller
{
    public function login(Request $request, User $user)
    {

    $get_challenge_signed = $request->all();
    $unarmored = OpenPGP::unarmor($get_challenge_signed['signature'], 'PGP SIGNATURE');
    $message = OpenPGP_Message::parse($unarmored);
    //dd($message);
    //Récupération du challenge_id
    $get_challenge_id = $get_challenge_signed['challenge_id'];
    $challenge_key = "challenge_id:{$get_challenge_id}";
    //dd($get_challenge_id);
    //dd($challenge_key);

    //Recupération et suprression automatique du catch
    $get_cache = Cache::pull($challenge_key);
    //dd($get_cache);

    if(!$get_cache) {
    return response()->json([
    'message' => 'Challenge invalid ou expiré'
    ], 401);
    }


     $fingerprint = null;

foreach ($message->packets as $packet) {
    if ($packet instanceof \OpenPGP_SignaturePacket) {
        $subpackets = array_merge($packet->hashed_subpackets, $packet->unhashed_subpackets);

        foreach ($subpackets as $subpacket) {
            // Tag 33 = Issuer Fingerprint
            if (($subpacket->tag ?? null) === 33 && !empty($subpacket->data)) {
                // On retire le 1er octet (version de clé 0x04) et on convertit en hexadécimal
                $rawFingerprint = substr($subpacket->data, 1);
                $fingerprint = strtoupper(bin2hex($rawFingerprint));
                break 2;
            }
        }
    }
}

//dd($fingerprint);



//$user = DB::table('users')->where('fingerprint', '=', $fingerprint)->get();

$user = User::Where('fingerprint', $fingerprint)->first();
//dd($user);

if(!$user) {

return response()->json([
'message' => 'Echec d\'authentifcation',
], 401);
}

$token = $user->createToken("auth_token")->plainTextToken;

return response()->json([
'message' => 'Défis rélévé. Connexion réussie !',
'pseudo' => $user->pseudo,
'token' => $token,
], 200);




    }



    public function logout(Request $request, User $user) {

    $request->user()->currentAccessToken()->delete();

    return response()->json([
    'message' => 'Déconnexion réussie'
    ], 200);
    

    
    }

    }

