<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class ArticleController extends Controller
{
    public function index()
    {
        if (Auth::user()->role != 1) return redirect()->route('home');
        $articles = Article::orderBy('id', 'desc')->paginate(10);
        return view('admin.article.index', compact('articles'));
    }

    public function create()
    {
        if (Auth::user()->role != 1) return redirect()->route('home');
        return view('admin.article.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:articles',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);
        
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('legacy/uploads/imgarticle'), $imageName);
            $data['image'] = $imageName;
        }

        Article::create($data);
        return redirect()->route('admin.articles.index')->with('success', 'Thêm bài viết thành công.');
    }

    public function edit(Article $article)
    {
        if (Auth::user()->role != 1) return redirect()->route('home');
        return view('admin.article.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:articles,title,'.$article->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('legacy/uploads/imgarticle'), $imageName);
            $data['image'] = $imageName;
        } else {
            unset($data['image']);
        }

        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success', 'Cập nhật bài viết thành công.');
    }

    public function destroy(Article $article)
    {
        if (Auth::user()->role != 1) return redirect()->route('home');
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Xóa bài viết thành công.');
    }
}
