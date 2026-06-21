<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::all(), 200);
    }

    public function show(string $id)
    {
        return response()->json(User::findOrFail($id));
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'firstname' => 'sometimes|string|max:255',
            'lastname'  => 'sometimes|string|max:255',
            'email'     => 'sometimes|email|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Profil mis à jour !',
            'user'    => $user,
        ]);
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
        $user->save();

        return response()->json([
            'message'    => 'Photo de profil mise à jour !',
            'avatar_url' => $user->avatar_url,
        ]);
    }

    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => "L'ancien mot de passe est incorrect"], 422);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return response()->json(['message' => 'Mot de passe modifié avec succès !']);
    }

    public function destroy(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $keepContent = $request->boolean('keep_content');

        if ($keepContent) {
            $user->posts()->update(['user_id' => null]);
            $user->comments()->update(['user_id' => null]);
        } else {
            $user->posts()->each(function ($post) {
                if ($post->image_path) {
                    Storage::disk('public')->delete($post->image_path);
                }
                $post->delete();
            });
            $user->comments()->delete();
        }

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->postLikes()->delete();
        $user->commentLikes()->delete();
        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'message' => $keepContent
                ? 'Compte supprimé. Votre contenu a été anonymisé.'
                : 'Compte et contenu supprimés.',
        ]);
    }
}
