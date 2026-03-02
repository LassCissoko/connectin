<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;


use Symfony\Component\Routing\Loader\Configurator\Routes;
use function Laravel\Prompts\error;

class AuthController extends Controller
{

    // public function showSignUp() {
    //     if(Auth::check()) {
    //     // return redirect()->route('api.php');
    //     return response()->json(['message' => "Connexion réussie"]);
    //     }
    //     // Redirection vers la page de connexion
    //     // return response()->json(['message' => "Erreur de connexion"]);
        

    // }
    // public function showFormLogin() {
    //     if(Auth::check()) {
    //     return redirect()->route('api.php');
    //     }
    //     // Redirection vers la page de connexion
    //     return response()->json(['message' => "Erreur de connexion"]);
    // }

    public function register(Request $request) {
        $credentials = $request->validate([
        "firstname" => ["required", "string", "max:255"],
        "lastname" => ["required", "string", "max:255"],
        "email" => ["email", "required", "unique:users"], // unique permet de vérifer que l'email est pas déja dans la BDD
        "password"=> ["required", "confirmed", Password::defaults()]
        ]);

        $user = User::create([
        'firstname' => $credentials['firstname'],
        'lastname' => $credentials['lastname'],
        'email' => $credentials['email'],
        'password' =>  Hash::make($credentials['password']),
        ]);

        // Génération du token et l'user et directement connecté après l'inscription
        $token = $user->createToken('main')->plainTextToken;

        return response()->json([
        'user' => $user,
        'token' =>$token
        ], 201); // 201 Créer avec succès
    }

    public function login(Request $request) {
        $request->validate([
        'email' => 'required',
        'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            /**@var \App\Models\User $user*/
            $user->tokens()->delete();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Connexion réussie',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ], 200);
        // Redirection vers la page d'accueil
        }

        return response()->json(['message' => 'Identifiants incorrects'], 401);
    }

    public function logout(Request $request) {
    $user = Auth::user();
 
    if (!$user) {
    return response()->json(['message' => 'Utilisateur non authentifié'], 401);
    }
        /**@var \App\Models\User $user*/
        /**@var \Laravel\Sanctum\PersonalAccessToken $token */
        $token = $user->currentAccessToken();
        $token->delete();

        return response()->json(['message' => "Déconnexion réuissie & token supprimé"], 200);
        // Redirection vers la page de connexion
    }
};