@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Crear Nuevo Producto</h1>
        <p class="mt-2 text-gray-600">El sistema automáticamente asignará la base de datos según la categoría</p>
    </div>

    <div class="bg-white shadow-lg rounded-lg p-6">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Producto *</label>
                    <input type="text" name="name" id="name" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border"
                           value="{{ old('name') }}"
                           placeholder="Ej: Laptop Dell XPS 15">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Descripción *</label>
                    <textarea name="description" id="description" rows="3" required
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border"
                              placeholder="Describe las características del producto">{{ old('description') }}</textarea>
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
                                   value="{{ old('price') }}"
                                   placeholder="0.00">
                        </div>
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700">Stock *</label>
                        <input type="number" name="stock" id="stock" min="0" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border"
                               value="{{ old('stock') }}"
                               placeholder="0">
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">Categoría *</label>
                        <select name="category" id="category" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-4 py-2 border">
                            <option value="">Selecciona categoría</option>
                            <optgroup label="Tecnología (MongoDB Tasks1)">
                                <option value="electronics">Electronics</option>
                                <option value="computers">Computers</option>
                                <option value="phones">Phones</option>
                                <option value="technology">Technology</option>
                            </optgroup>
                            <optgroup label="Otros (MongoDB Tasks2)">
                                <option value="books">Books</option>
                                <option value="sports">Sports</option>
                                <option value="food">Food</option>
                                <option value="clothing">Clothing</option>
                                <option value="home">Home</option>
                                <option value="toys">Toys</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Fragmentación automática:</strong> Los productos de tecnología se guardarán en <strong>MongoDB Tasks1</strong>, 
                                mientras que otros productos irán a <strong>MongoDB Tasks2</strong>.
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
                        Guardar Producto
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
