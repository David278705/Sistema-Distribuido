<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Llamar al servicio de autenticación externo
        $result = $this->authService->login(
            $credentials['email'],
            $credentials['password']
        );

        if ($result['success']) {
            // Guardar token JWT y datos de usuario en la sesión
            $request->session()->put('auth_token', $result['data']['token']);
            $request->session()->put('user', $result['data']['user']);
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => $result['message'] ?? 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Llamar al servicio de autenticación externo
        $result = $this->authService->register(
            $validated['name'],
            $validated['username'],
            $validated['email'],
            $validated['password']
        );

        if ($result['success']) {
            // Guardar token JWT y datos de usuario en la sesión
            $request->session()->put('auth_token', $result['data']['token']);
            $request->session()->put('user', $result['data']['user']);
            $request->session()->regenerate();

            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => $result['message'] ?? 'Error al registrar usuario. Intente nuevamente.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget('auth_token');
        $request->session()->forget('user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}
