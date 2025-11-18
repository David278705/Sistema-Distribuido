<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AuthService;
use Symfony\Component\HttpFoundation\Response;

class VerifyJWT
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->session()->get('auth_token');

        if (!$token) {
            return redirect('/login')->with('error', 'Por favor, inicie sesión');
        }

        // Verificar token con el servicio de autenticación
        $result = $this->authService->verifyToken($token);

        if (!$result['success']) {
            $request->session()->forget('auth_token');
            $request->session()->forget('user');
            return redirect('/login')->with('error', 'Sesión expirada. Por favor, inicie sesión nuevamente');
        }

        // Actualizar datos de usuario en sesión
        $request->session()->put('user', $result['data']['user']);

        return $next($request);
    }
}
