<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
        $user->update($data);
        return response()->json(['success' => true, 'message' => 'Perfil actualizado', 'user' => $user]);

    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->save();
        return response()->json(['success' => true, 'message' => 'Contraseña actualizada']);
    }

    public function updateAvatar(Request $request) {
        $user = $request->user();
        $request->validate(['avatar' => 'required|image|max:2048']);
        $filename = 'avatar_' . $user->id . '.' . $request->avatar->extension();
        $path = $request->avatar->storeAs('avatars', $filename, 'public');
        $user->avatar = '/storage/' . $path;
        $user->save();
        return response()->json(['success' => true, 'avatar' => $user->avatar]);
    }
}
