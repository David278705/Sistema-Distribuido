@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Editar Producto</h1>
        <p class="mt-2 text-gray-600">Actualmente en: <strong>{{ $connection }}</strong></p>
    </div>

    <div class="bg-white shadow-lg rounded-lg p-6">
        <form method="POST" action="{{ route('products.update', $product->_id) }}">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Producto *</label>
                    <input type="text" name="name" id="name" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border"
                           value="{{ old('name', $product->name) }}">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Descripción *</label>
                    <textarea name="description" id="description" rows="3" required
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700">Precio *</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">$</span>
                            </div>
                            <input type="number" name="price" id="price" step="0.01" min="0" required
                                   class="block w-full pl-7 pr-12 rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border"
                                   value="{{ old('price', $product->price) }}">
                        </div>
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700">Stock *</label>
                        <input type="number" name="stock" id="stock" min="0" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border"
                               value="{{ old('stock', $product->stock) }}">
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">Categoría *</label>
                        <select name="category" id="category" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border">
                            <option value="">Selecciona categoría</option>
                            <optgroup label="Tecnología (MongoDB Tasks1)">
                                <option value="electronics" {{ old('category', $product->category) == 'electronics' ? 'selected' : '' }}>Electronics</option>
                                <option value="computers" {{ old('category', $product->category) == 'computers' ? 'selected' : '' }}>Computers</option>
                                <option value="phones" {{ old('category', $product->category) == 'phones' ? 'selected' : '' }}>Phones</option>
                                <option value="technology" {{ old('category', $product->category) == 'technology' ? 'selected' : '' }}>Technology</option>
                            </optgroup>
                            <optgroup label="Otros (MongoDB Tasks2)">
                                <option value="books" {{ old('category', $product->category) == 'books' ? 'selected' : '' }}>Books</option>
                                <option value="sports" {{ old('category', $product->category) == 'sports' ? 'selected' : '' }}>Sports</option>
                                <option value="food" {{ old('category', $product->category) == 'food' ? 'selected' : '' }}>Food</option>
                                <option value="clothing" {{ old('category', $product->category) == 'clothing' ? 'selected' : '' }}>Clothing</option>
                                <option value="home" {{ old('category', $product->category) == 'home' ? 'selected' : '' }}>Home</option>
                                <option value="toys" {{ old('category', $product->category) == 'toys' ? 'selected' : '' }}>Toys</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <strong>Nota:</strong> Si cambias la categoría de un producto tecnológico a otro tipo (o viceversa), 
                                el producto se moverá automáticamente entre <strong>MongoDB Tasks1</strong> y <strong>MongoDB Tasks2</strong>.
                            </p>
                        </div>
                    </div>
                </div>

                @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('products.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancelar
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Actualizar Producto
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
