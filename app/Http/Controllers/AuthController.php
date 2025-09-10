<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Credenciales fijas
    private $admin_email = 'admin@example.com';
    private $admin_password = '123456';

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($request->email === $this->admin_email && $request->password === $this->admin_password) {
            $request->session()->put('admin_logged', true);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Correo o contraseña incorrectos.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_logged');
        return redirect('/login')->with('success', 'Has cerrado sesión correctamente.');
    }
}
