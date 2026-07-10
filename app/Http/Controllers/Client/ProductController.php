<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', 1);

        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->has('kyw') && $request->kyw != '') {
            $query->where('name', 'like', '%' . $request->kyw . '%');
        }

        $products = $query->orderBy('id', 'desc')->paginate(12);
        $categories = Category::all();
        $hotProducts = Product::where('is_active', 1)->orderBy('views', 'desc')->take(5)->get();

        return view('client.product.index', compact('products', 'categories', 'hotProducts'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $product->increment('views');

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', 1)
            ->take(4)->get();
            
        $categories = Category::all();
        $hotProducts = Product::where('is_active', 1)->orderBy('views', 'desc')->take(5)->get();

        return view('client.product.show', compact('product', 'relatedProducts', 'categories', 'hotProducts'));
    }
}
