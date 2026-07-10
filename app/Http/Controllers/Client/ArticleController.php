<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\Controller;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('is_active', 1)->orderBy('id', 'desc')->paginate(10);
        $categories = Category::all();
        $hotProducts = Product::where('is_active', 1)->orderBy('views', 'desc')->take(5)->get();
        return view('client.article.index', compact('articles', 'categories', 'hotProducts'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        $article->increment('views');
        
        $categories = Category::all();
        $hotProducts = Product::where('is_active', 1)->orderBy('views', 'desc')->take(5)->get();
        
        return view('client.article.show', compact('article', 'categories', 'hotProducts'));
    }
}
