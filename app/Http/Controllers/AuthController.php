<?php
// ============================================================
// CONTROLLER : AuthController
// app/Http/Controllers/AuthController.php
// ============================================================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt() vérifie email + mot de passe
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate(); // sécurité : renouvelle l'ID session
            return redirect()->intended(route('dashboard'));
        }

        // Renvoie vers le login avec erreur
        return back()->withErrors([
            'email' => 'Identifiants incorrects.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
