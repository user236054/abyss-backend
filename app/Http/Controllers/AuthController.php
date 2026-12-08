<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AuthController extends Controller
{
    public function login(Request $request, User $user)
    {
    $validated = $request->validate([
    'pseudo' => 'required|string',
    'password' => 'required|string',
    ]);
    if(Auth::attempt($validated)) {

    $request->session()->regenerate();
    return response()->json([

    'message' => 'Authentification réussie',
    'pseudo' => Auth::$user()->pseudo,
    ]);
    }

    else {
    return response()->json([
    'Error' => 'Erreur lors de l\'authentiication',
    ], 401);
    }


    

    }    
}
