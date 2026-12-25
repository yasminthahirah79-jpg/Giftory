<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Login Google memakai OAuth 2.0 (authorization code) lewat HTTP client Laravel,
 * sehingga tidak membutuhkan paket tambahan. Kredensial dibaca dari .env:
 * GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, GOOGLE_REDIRECT_URI.
 */
class GoogleController extends Controller
{
    public function redirect(Request $request)
    {
        if (! config('services.google.client_id')) {
            return redirect()->route('login')->withErrors(['email' => __('Google login is not configured yet. Please use email and password.')]);
        }

        $state = Str::random(40);
        $request->session()->put('google_state', $state);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request)
    {
        $gagal = fn () => redirect()->route('login')->withErrors(['email' => __('Google login failed. Please try again.')]);

        if (! $request->filled('code') || ! hash_equals((string) $request->session()->pull('google_state'), (string) $request->query('state'))) {
            return $gagal();
        }

        $token = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $request->query('code'),
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => config('services.google.redirect'),
            'grant_type' => 'authorization_code',
        ]);
        if (! $token->ok()) {
            return $gagal();
        }

        $profil = Http::withToken($token->json('access_token'))->get('https://www.googleapis.com/oauth2/v3/userinfo');
        if (! $profil->ok() || ! $profil->json('email') || ! $profil->json('email_verified')) {
            return $gagal();
        }

        $user = User::where('email', $profil->json('email'))->first();
        if ($user && $user->role !== 'customer') {
            return redirect()->route('login')->withErrors(['email' => __('Admin accounts must sign in from the admin page.')]);
        }
        $user ??= User::create([
            'name' => $profil->json('name') ?: $profil->json('email'),
            'email' => $profil->json('email'),
            'password' => Str::random(40),
            'role' => 'customer',
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', __('Welcome, :name', ['name' => $user->name]));
    }
}
