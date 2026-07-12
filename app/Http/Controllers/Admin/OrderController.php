<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function index()
    {
        if (Auth::user()->role != 1) return redirect()->route('home');
        $orders = Order::orderBy('id', 'desc')->paginate(15);
        return view('admin.order.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->role != 1) return redirect()->route('home');
        $order = Order::findOrFail($id);
        $request->validate([
            'status' => 'required|in:0,1,2,3,4'
        ]);
        
        $order->update(['status' => $request->status]);
        return redirect()->route('admin.orders.index')->with('success', 'Cập nhật trạng thái đơn hàng thành công.');
    }
}
