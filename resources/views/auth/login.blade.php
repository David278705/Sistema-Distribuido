@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-gray-800 to-slate-900 py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-gray-800 p-6 sm:p-8 md:p-10 rounded-2xl shadow-2xl border border-gray-700">
        <div class="text-center">
            <div class="mx-auto h-16 w-16 bg-gradient-to-r from-blue-600 to-cyan-600 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-database text-white text-2xl"></i>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">
                Bienvenido
            </h2>
            <p class="mt-2 text-sm text-gray-400">
                Sistema Distribuido MongoDB
            </p>
        </div>
        
        <form class="mt-6 space-y-5" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">
                        <i class="fas fa-envelope text-blue-400 mr-2"></i>Correo Electrónico
                    </label>
                    <input id="email" name="email" type="email" required 
                           class="appearance-none block w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg placeholder-gray-500 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" 
                           placeholder="tu@email.com"
                           value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">
                        <i class="fas fa-lock text-blue-400 mr-2"></i>Contraseña
                    </label>
                    <input id="password" name="password" type="password" required 
                           class="appearance-none block w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg placeholder-gray-500 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" 
                           placeholder="••••••••">
                </div>
            </div>

            @if($errors->any())
            <div class="bg-red-900/50 border-l-4 border-red-500 p-4 rounded-r-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <ul class="text-sm text-red-200 space-y-1">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            <div>
                <button type="submit" 
                        class="w-full flex justify-center items-center py-3 px-4 border border-transparent text-sm font-semibold rounded-lg text-white bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transform transition hover:scale-105 shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Iniciar Sesión
                </button>
            </div>
        </form>

        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-600"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-gray-800 text-gray-400">o</span>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center w-full py-3 px-4 border-2 border-blue-500 text-sm font-semibold rounded-lg text-blue-400 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                <i class="fas fa-user-plus mr-2"></i>
                Crear Cuenta Nueva
            </a>
        </div>

        <div class="mt-4 bg-gray-700/50 p-4 rounded-lg border border-gray-600">
            <p class="text-xs text-gray-300 font-semibold mb-2">
                <i class="fas fa-info-circle text-blue-400 mr-1"></i> Cuenta de prueba:
            </p>
            <div class="space-y-1">
                <p style="margin-bottom: 0.5rem" class="text-xs text-gray-400"><span class="font-mono bg-gray-900 px-2 py-1 rounded text-gray-300">admin@example.com</span></p>
                <p class="text-xs text-gray-400"><span class="font-mono bg-gray-900 px-2 py-1 rounded text-gray-300">password</span></p>
            </div>
        </div>
    </div>
</div>
@endsection
