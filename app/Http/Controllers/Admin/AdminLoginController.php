<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm() { return view('admin.auth.login'); }

    public function login(Request $request) {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                return back()->withErrors(['email' => __('This account is not an admin account.')])->onlyInput('email');
            }
            return redirect()->route('admin.dashboard')->with('success', __('Welcome back.'));
        }
        return back()->withErrors(['email' => __('Incorrect email or password.')])->onlyInput('email');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', __('You have been signed out.'));
    }
}