@extends('layouts.app')

@section('title', 'Ver Producto')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
            <p class="mt-2 text-gray-600">Detalles del producto</p>
        </div>
        <div class="space-x-3">
            <a href="{{ route('products.edit', $product->_id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                <i class="fas fa-edit mr-2"></i>
                Editar
            </a>
            <a href="{{ route('products.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Volver
            </a>
        </div>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Nombre</h3>
                    <p class="mt-2 text-lg text-gray-900">{{ $product->name }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Categoría</h3>
                    <p class="mt-2">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                            @if(in_array($product->category, ['electronics', 'computers', 'phones', 'technology']))
                                bg-blue-100 text-blue-800
                            @else
                                bg-green-100 text-green-800
                            @endif">
                            {{ ucfirst($product->category) }}
                        </span>
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Precio</h3>
                    <p class="mt-2 text-2xl font-bold text-green-600">${{ number_format($product->price, 2) }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Stock Disponible</h3>
                    <p class="mt-2">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                            @if($product->stock > 10)
                                bg-green-100 text-green-800
                            @elseif($product->stock > 0)
                                bg-yellow-100 text-yellow-800
                            @else
                                bg-red-100 text-red-800
                            @endif">
                            {{ $product->stock }} unidades
                        </span>
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Descripción</h3>
                    <p class="mt-2 text-gray-900">{{ $product->description }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Base de Datos</h3>
                    <p class="mt-2">
                        @if($product->getConnectionName() == 'mongodb_tasks1')
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                                MongoDB Tasks1 (Tecnología)
                            </span>
                        @else
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                MongoDB Tasks2 (Otros)
                            </span>
                        @endif
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">ID del Producto</h3>
                    <p class="mt-2 text-sm text-gray-600 font-mono">{{ $product->_id }}</p>
                </div>

                @if($product->specifications)
                <div class="md:col-span-2">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Especificaciones</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($product->specifications as $key => $value)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">{{ ucfirst($key) }}</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $value }}</dd>
                            </div>
                            @endforeach
                        </dl>
                    </div>
                </div>
                @endif

                <div class="md:col-span-2 pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Creado:</span>
                            <span class="text-gray-900 ml-2">{{ $product->created_at ? $product->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Actualizado:</span>
                            <span class="text-gray-900 ml-2">{{ $product->updated_at ? $product->updated_at->format('d/m/Y H:i') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 px-6 py-4 flex justify-between">
            <form action="{{ route('products.destroy', $product->_id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                    <i class="fas fa-trash mr-2"></i>
                    Eliminar Producto
                </button>
            </form>
            <a href="{{ route('products.edit', $product->_id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                <i class="fas fa-edit mr-2"></i>
                Editar Producto
            </a>
        </div>
    </div>
</div>
@endsection
