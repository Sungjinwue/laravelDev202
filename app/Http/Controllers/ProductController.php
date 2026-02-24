<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function category($slug)
    {
        require app_path('data.php');
        $category = getCategoryById($slug);
        if (!$category) {
            abort(404);
        }
        $products = getProductsByCategory($category['id']);
        return view('category', compact('category', 'products', 'config'));
    }

    public function show($id)
    {
        require app_path('data.php');
        $product = getProductById($id);
        if (!$product) {
            abort(404);
        }
        $category = getCategoryById($product['category']);
        return view('product-detail', compact('product', 'category', 'config'));
    }
}
