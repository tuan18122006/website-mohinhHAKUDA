<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role != 1) {
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập Admin.');
        }

        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalArticles = Article::count();

        return view('admin.dashboard', compact('totalUsers', 'totalProducts', 'totalOrders', 'totalArticles'));
    }
}
