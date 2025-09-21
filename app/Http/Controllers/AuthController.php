<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm() {
        return view('auth.login');
    }

    //public function login(Request $request) {
        //$user = Usuario::where('email', $request->email)->first();
        public function login(Request $request) {
    $user = Usuario::where('email', $request->email)->first();

    // DEBUG TEMPORAL:
    

        if ($user && Hash::check($request->password, $user->password_hash)) {
            Auth::login($user);
            if ($user->rol === 'admin') {
                return redirect('/admin/dashboard');
            } elseif ($user->rol === 'desarrollador') {
                return redirect('/dev/dashboard');
            } else {
                return redirect('/home');
            }
        }
        return back()->withErrors(['email' => 'Correo o contraseña incorrectos.']);
    }

    public function showRegisterForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'username' => 'required|unique:usuarios,username',
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Usuario::create([
            'username' => $request->username,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
            'rol' => 'desarrollador', // o el rol que prefieras
            'estado' => true,
        ]);

        Auth::login($user);
        return redirect('/dev/dashboard');
    }

    public function logout(Request $request) {
        Auth::logout();
        return redirect('/login');
    }
}