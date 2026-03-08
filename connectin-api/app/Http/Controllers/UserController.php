<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(User::all(),200);
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(User::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        if(Auth::id() != $id) {
            return response()->json(['message' => "Action non autorisée"], 403);
        }

        $user = User::findOrFail($id);

        // Modification  du profil
        $validated = $request->validate([
        'firstname' => 'sometimes|string|max:255',
        'lastname' => 'sometimes|string|max:255',
        'email' => 'sometimes|email|unique:users,email,' . $user->id
        ]);

        $user->update($validated);

        return response()->json([
        'message' => "Votre profil à était mis à jour !",
        'user' => $user
        ], 200);
    }

    public function updatePassword(Request $request) {
        /**@var \App\Models\User $user*/
        $user = Auth::user();


        $request->validate([
        'current_password' => 'required|string',
        'new_password' => ['required', 'confirmed', Password::min(8)]
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => "L'ancien mot de passe est incorrect"], 422);
        }
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json(['message' => "Mot de passe modifié avec succès !"]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(request $request)
    {
        $user = $request->user();

        $keepContent = $request->boolean('keep_content');

        if ($keepContent) {
            $user->posts()->update(['user_id' => null]);
            $user->comments()->update(['user_id' => null]);
        } else {
            $user->posts()->delete();
            $user->comments()->delete();
        }

    // Supression des likes
    $user->postLikes()->delete();
    $user->commentLikes()->delete();

    // Supressions des tokens & de l'utilisateur
    $user->tokens()->delete();
    $user->delete();

    return response()->json([
    'message' => 'Compte supprimé' . ($keepContent ? ' Contenu anonyme.' : " Contenu supprimé")
    ], 200);

    }
};