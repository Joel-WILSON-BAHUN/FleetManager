<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Afficher le formulaire de connexion (GET /auth)
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Afficher le formulaire d'inscription (GET /auth/inscription)
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Afficher le formulaire de mot de passe oublié (GET /auth/mot-de-passe)
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    // Connexion (FLEET-6)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email' => 'Identifiants incorrects.'])->withInput();
    }

    // Inscription (FLEET-5)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    // Traiter la demande de réinitialisation directe (FLEET-8)
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

       
        return back()->with('status', 'Si cette adresse existe, un lien de réinitialisation a été envoyé.');
    }

    // Déconnexion (FLEET-7)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.form');
    }
}