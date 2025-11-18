@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-2 text-gray-600">Bienvenido, {{ session('user')['name'] ?? 'Usuario' }}</p>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
        <div class="bg-white overflow-hidden shadow-lg rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <i class="fas fa-laptop text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Productos Tech</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $techProducts }}</dd>
                        </dl>
                        <p class="text-xs text-gray-500 mt-1">MongoDB Tasks1</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-lg rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <i class="fas fa-shopping-bag text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Otros Productos</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $otherProducts }}</dd>
                        </dl>
                        <p class="text-xs text-gray-500 mt-1">MongoDB Tasks2</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-lg rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                        <i class="fas fa-box-open text-white text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Productos</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $totalProducts }}</dd>
                        </dl>
                        <p class="text-xs text-gray-500 mt-1">Fragmentación Horizontal</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secciones del Sistema -->
    <div class="bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Módulos del Sistema</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('products.index') }}" class="block p-6 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:shadow-xl transition transform hover:scale-105">
                <div class="text-white">
                    <i class="fas fa-boxes text-3xl mb-3"></i>
                    <h3 class="text-lg font-semibold">Ventas</h3>
                    <p class="text-sm mt-2">Gestión de productos (CRUD)</p>
                </div>
            </a>

            <div class="block p-6 bg-gradient-to-r from-green-500 to-green-600 rounded-lg opacity-75">
                <div class="text-white">
                    <i class="fas fa-chart-line text-3xl mb-3"></i>
                    <h3 class="text-lg font-semibold">Administración</h3>
                    <p class="text-sm mt-2">Próximamente</p>
                </div>
            </div>

            <div class="block p-6 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg opacity-75">
                <div class="text-white">
                    <i class="fas fa-bullhorn text-3xl mb-3"></i>
                    <h3 class="text-lg font-semibold">Marketing</h3>
                    <p class="text-sm mt-2">Próximamente</p>
                </div>
            </div>

            <div class="block p-6 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg opacity-75">
                <div class="text-white">
                    <i class="fas fa-chart-bar text-3xl mb-3"></i>
                    <h3 class="text-lg font-semibold">Estadísticas</h3>
                    <p class="text-sm mt-2">Próximamente</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Información del Sistema -->
    <div class="mt-8 bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Arquitectura del Sistema</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border-l-4 border-blue-500 pl-4">
                <h3 class="font-semibold text-gray-900">MongoDB Auth</h3>
                <p class="text-sm text-gray-600">Base de datos de autenticación</p>
                <p class="text-xs text-gray-500 mt-1">Puerto: 27017</p>
            </div>
            <div class="border-l-4 border-green-500 pl-4">
                <h3 class="font-semibold text-gray-900">MongoDB Tasks1</h3>
                <p class="text-sm text-gray-600">Productos tecnológicos</p>
                <p class="text-xs text-gray-500 mt-1">Puerto: 27018</p>
            </div>
            <div class="border-l-4 border-purple-500 pl-4">
                <h3 class="font-semibold text-gray-900">MongoDB Tasks2</h3>
                <p class="text-sm text-gray-600">Otros productos</p>
                <p class="text-xs text-gray-500 mt-1">Puerto: 27019</p>
            </div>
        </div>
    </div>
</div>
@endsection
