<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products   = Product::where('active', true)->orderBy('id')->get()->toArray();
        $categories = Category::active()->orderBy('sort_order')->orderBy('id')->get();
        return view('products', compact('products', 'categories'));
    }
}
