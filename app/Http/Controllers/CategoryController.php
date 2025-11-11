<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return response()->json([
            'products' => $products,
        ]);
    }
}
