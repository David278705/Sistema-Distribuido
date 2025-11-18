<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AuthService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('AUTH_SERVICE_URL', 'http://auth-service:3000');
    }

    /**
     * Registrar un nuevo usuario
     */
    public function register($name, $username, $email, $password)
    {
        try {
            $response = Http::timeout(10)->post("{$this->baseUrl}/api/auth/register", [
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => $password,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json('data'),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message', 'Error al registrar usuario'),
            ];

        } catch (\Exception $e) {
            Log::error('Error en AuthService::register: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error de conexión con el servicio de autenticación',
            ];
        }
    }

    /**
     * Iniciar sesión
     */
    public function login($email, $password)
    {
        try {
            $response = Http::timeout(10)->post("{$this->baseUrl}/api/auth/login", [
                'email' => $email,
                'password' => $password,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json('data'),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message', 'Credenciales inválidas'),
            ];

        } catch (\Exception $e) {
            Log::error('Error en AuthService::login: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error de conexión con el servicio de autenticación',
            ];
        }
    }

    /**
     * Verificar token JWT
     */
    public function verifyToken($token)
    {
        try {
            $response = Http::timeout(10)
                ->withToken($token)
                ->post("{$this->baseUrl}/api/auth/verify");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json('data'),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message', 'Token inválido'),
            ];

        } catch (\Exception $e) {
            Log::error('Error en AuthService::verifyToken: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al verificar token',
            ];
        }
    }

    /**
     * Obtener información de usuario por ID
     */
    public function getUserById($userId, $token)
    {
        try {
            $response = Http::timeout(10)
                ->withToken($token)
                ->get("{$this->baseUrl}/api/auth/user/{$userId}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json('data'),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message', 'Usuario no encontrado'),
            ];

        } catch (\Exception $e) {
            Log::error('Error en AuthService::getUserById: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener usuario',
            ];
        }
    }

    /**
     * Verificar si el servicio de autenticación está disponible
     */
    public function healthCheck()
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/health");
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error en AuthService::healthCheck: ' . $e->getMessage());
            return false;
        }
    }
}
