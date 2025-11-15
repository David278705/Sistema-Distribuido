<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuarios de ejemplo en mongodb_auth
        User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
        ]);

        // Crear productos de tecnología (van a mongodb_tasks1)
        $techProducts = [
            [
                'name' => 'Laptop Dell XPS 15',
                'description' => 'High-performance laptop for professionals',
                'price' => 1299.99,
                'category' => 'electronics',
                'stock' => 15,
                'specifications' => [
                    'processor' => 'Intel Core i7',
                    'ram' => '16GB',
                    'storage' => '512GB SSD'
                ]
            ],
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest Apple smartphone',
                'price' => 999.99,
                'category' => 'phones',
                'stock' => 25,
                'specifications' => [
                    'screen' => '6.1 inches',
                    'camera' => '48MP',
                    'storage' => '256GB'
                ]
            ],
            [
                'name' => 'MacBook Pro M3',
                'description' => 'Apple\'s most powerful laptop',
                'price' => 1999.99,
                'category' => 'computers',
                'stock' => 10,
                'specifications' => [
                    'processor' => 'Apple M3',
                    'ram' => '32GB',
                    'storage' => '1TB SSD'
                ]
            ],
        ];

        foreach ($techProducts as $productData) {
            $product = new Product();
            $product->setConnectionByCategory($productData['category']);
            $product->fill($productData);
            $product->save();
            echo "✓ Producto '{$productData['name']}' guardado en mongodb_tasks1\n";
        }

        // Crear productos no tecnológicos (van a mongodb_tasks2)
        $otherProducts = [
            [
                'name' => 'Laravel: Up & Running',
                'description' => 'A Framework for Building Modern PHP Apps',
                'price' => 49.99,
                'category' => 'books',
                'stock' => 50,
                'specifications' => [
                    'author' => 'Matt Stauffer',
                    'pages' => 550,
                    'publisher' => 'O\'Reilly'
                ]
            ],
            [
                'name' => 'Nike Air Max',
                'description' => 'Comfortable running shoes',
                'price' => 129.99,
                'category' => 'sports',
                'stock' => 30,
                'specifications' => [
                    'brand' => 'Nike',
                    'size' => '42',
                    'color' => 'Black'
                ]
            ],
            [
                'name' => 'Organic Coffee Beans',
                'description' => 'Premium Arabica coffee',
                'price' => 24.99,
                'category' => 'food',
                'stock' => 100,
                'specifications' => [
                    'weight' => '1kg',
                    'origin' => 'Colombia',
                    'roast' => 'Medium'
                ]
            ],
        ];

        foreach ($otherProducts as $productData) {
            $product = new Product();
            $product->setConnectionByCategory($productData['category']);
            $product->fill($productData);
            $product->save();
            echo "✓ Producto '{$productData['name']}' guardado en mongodb_tasks2\n";
        }

        echo "\n";
        echo "========================================\n";
        echo "Seeder completado exitosamente!\n";
        echo "========================================\n";
        echo "Usuarios creados: 2 (en mongodb_auth)\n";
        echo "Productos tech: 3 (en mongodb_tasks1)\n";
        echo "Productos otros: 3 (en mongodb_tasks2)\n";
        echo "========================================\n";
    }
}
