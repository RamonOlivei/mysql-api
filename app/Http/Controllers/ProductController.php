<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Listar produtos
    public function index()
    {
        return Product::all();
    }

    // Cadastrar produto
    public function store(Request $request)
    {
        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price
        ]);

        return response()->json($product, 201);
    }
}