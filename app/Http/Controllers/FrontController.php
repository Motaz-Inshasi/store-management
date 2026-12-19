<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class FrontController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with('category')->orderBy('id', 'desc')->paginate(6);
        $currentCategory = null;
        return view('home.index', compact('categories', 'products', 'currentCategory'));
    }

    public function category($id)
    {
        $categories = Category::orderBy('name')->get();
        $currentCategory = Category::findOrFail($id);
        $products = Product::with('category')->where('category_id', $id)->orderBy('id', 'desc')->paginate(6);
        return view('home.index', compact('categories', 'products', 'currentCategory'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('home.show', compact('product'));
    }
}
