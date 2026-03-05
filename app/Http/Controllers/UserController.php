<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // 1. LISTER les utilisateurs (Sauf mot de passe)
    public function index()
    {
        return response()->json(User::select('id', 'username', 'role', 'created_at')->get());
    }

    // 2. CRÉER un utilisateur (Admin ou Register)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:users,username|max:255',
            'password' => 'required|string|min:4',
            'role'     => 'nullable|string'
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'] ?? 'client',
        ]);

        return response()->json(['message' => 'Utilisateur créé', 'user' => $user], 201);
    }

    // 3. METTRE À JOUR un utilisateur
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'Utilisateur non trouvé'], 404);

        $validated = $request->validate([
            // Unique mais ignore l'ID actuel de l'utilisateur
            'username' => ['required', 'string', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:4',
            'role'     => 'required|string'
        ]);

        $user->username = $validated['username'];
        $user->role = $validated['role'];

        // On ne change le mot de passe que s'il est fourni
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json(['message' => 'Utilisateur mis à jour', 'user' => $user]);
    }

    // 4. SUPPRIMER un utilisateur
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'Utilisateur non trouvé'], 404);

        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé avec succès']);
    }

    // 5. STATISTIQUES (Nombre de clients)
    public function countClients()
    {
        $count = User::where('role', 'client')->count();
        return response()->json(['count' => $count]);
    }
}