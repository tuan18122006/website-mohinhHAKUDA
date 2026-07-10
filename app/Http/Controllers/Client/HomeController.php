<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $hotProducts = Product::where('is_active', 1)->orderBy('views', 'desc')->take(8)->get();
        $newProducts = Product::where('is_active', 1)->orderBy('id', 'desc')->take(8)->get();
        $articles = Article::where('is_active', 1)->orderBy('id', 'desc')->take(4)->get();
        
        return view('client.home', compact('categories', 'hotProducts', 'newProducts', 'articles'));
    }
}
