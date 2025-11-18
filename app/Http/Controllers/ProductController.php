<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Obtener productos de ambas bases de datos
        $techProducts = Product::on('mongodb_tasks1')->get();
        $otherProducts = Product::on('mongodb_tasks2')->get();
        
        // Combinar todos los productos
        $products = $techProducts->merge($otherProducts)->sortByDesc('created_at');

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'stock' => 'required|integer|min:0',
            'specifications' => 'nullable|array',
        ]);

        $product = new Product();
        $product->setConnectionByCategory($validated['category']);
        $product->fill($validated);
        
        // Obtener ID de usuario de la sesión
        $user = session('user');
        $product->created_by = $user['_id'] ?? null;
        
        $product->save();

        return redirect()->route('products.index')->with('success', 'Producto creado exitosamente en ' . $product->getConnectionName());
    }

    public function show($id)
    {
        // Buscar en ambas bases de datos
        $product = Product::on('mongodb_tasks1')->find($id);
        if (!$product) {
            $product = Product::on('mongodb_tasks2')->find($id);
        }

        if (!$product) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }

    public function edit($id)
    {
        // Buscar en ambas bases de datos
        $product = Product::on('mongodb_tasks1')->find($id);
        $connection = 'mongodb_tasks1';
        
        if (!$product) {
            $product = Product::on('mongodb_tasks2')->find($id);
            $connection = 'mongodb_tasks2';
        }

        if (!$product) {
            abort(404);
        }

        return view('products.edit', compact('product', 'connection'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'stock' => 'required|integer|min:0',
            'specifications' => 'nullable|array',
        ]);

        // Buscar en ambas bases de datos
        $product = Product::on('mongodb_tasks1')->find($id);
        if (!$product) {
            $product = Product::on('mongodb_tasks2')->find($id);
        }

        if (!$product) {
            abort(404);
        }

        // Si cambió de categoría y requiere mover de BD
        $newConnection = Product::getConnectionByCategory($validated['category']);
        if ($product->getConnectionName() !== $newConnection) {
            // Eliminar de la BD actual
            $oldId = $product->_id;
            $product->delete();
            
            // Crear en la nueva BD
            $product = new Product();
            $product->setConnection($newConnection);
        }

        $product->fill($validated);
        $product->save();

        return redirect()->route('products.index')->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy($id)
    {
        // Buscar en ambas bases de datos
        $product = Product::on('mongodb_tasks1')->find($id);
        if (!$product) {
            $product = Product::on('mongodb_tasks2')->find($id);
        }

        if (!$product) {
            abort(404);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Producto eliminado exitosamente');
    }
}
