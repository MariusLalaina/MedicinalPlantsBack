<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // INSCRIPTION (Register)
    public function register(Request $request)
    {
        // 1. On vérifie si le rôle demandé est 'admin'
        if ($request->role === 'admin') {
            // 2. On regarde si un admin existe déjà en base de données
            $adminExists = User::where('role', 'admin')->exists();
    
            if ($adminExists) {
                return response()->json([
                    'message' => 'Un administrateur est déjà configuré sur ce système.'
                ], 403); // 403 Forbidden
            }
        }
    
        // 3. Suite de votre logique de validation habituelle...
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|min:4',
            'role' => 'required|string'
        ]);
    
        // 4. Création de l'utilisateur
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
    
        return response()->json($user, 201);
    }

    // CONNEXION (Login)
    public function login(Request $request) {
        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }

        // On crée le Token pour React
        $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'access_token' => $token, // C'est cette clé qu'on va chercher en React
        'token_type' => 'Bearer',
        'user' => $user
    ]);
    }
}
