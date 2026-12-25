<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return view('profil.edit', [
            'user' => $user,
            'ringkas' => [
                'total' => Pesanan::where('user_id', $user->id)->count(),
                'aktif' => Pesanan::where('user_id', $user->id)->whereNotIn('status', ['Selesai', 'Dibatalkan'])->count(),
                'selesai' => Pesanan::where('user_id', $user->id)->where('status', 'Selesai')->count(),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);
        $user->update($data);

        return back()->with('success', __('Profile updated.'));
    }

    public function password(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['password_lama'], $user->password)) {
            return back()->withErrors(['password_lama' => __('Your current password is incorrect.')], 'password');
        }
        $user->update(['password' => $data['password']]);

        return back()->with('success', __('Password changed.'));
    }
}
