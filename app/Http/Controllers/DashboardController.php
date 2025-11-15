<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Obtener productos de ambas bases de datos
        $techProducts = Product::on('mongodb_tasks1')->count();
        $otherProducts = Product::on('mongodb_tasks2')->count();
        $totalProducts = $techProducts + $otherProducts;

        return view('dashboard', compact('techProducts', 'otherProducts', 'totalProducts'));
    }
}
