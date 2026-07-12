<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Voucher;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::orderBy('id', 'desc')->paginate(10);
        return view('admin.voucher.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.voucher.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:vouchers',
            'discount_type' => 'required|in:1,2',
            'discount_value' => 'required|integer|min:0',
            'min_order_value' => 'required|integer|min:0',
            'max_discount' => 'nullable|integer|min:0',
            'usage_limit' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
            'expires_at' => 'nullable|date',
        ]);

        Voucher::create($data);
        return redirect()->route('admin.vouchers.index')->with('success', 'Thêm Voucher thành công!');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.voucher.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $data = $request->validate([
            'code' => 'required|unique:vouchers,code,' . $voucher->id,
            'discount_type' => 'required|in:1,2',
            'discount_value' => 'required|integer|min:0',
            'min_order_value' => 'required|integer|min:0',
            'max_discount' => 'nullable|integer|min:0',
            'usage_limit' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
            'expires_at' => 'nullable|date',
        ]);

        $voucher->update($data);
        return redirect()->route('admin.vouchers.index')->with('success', 'Cập nhật Voucher thành công!');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return redirect()->route('admin.vouchers.index')->with('success', 'Xóa Voucher thành công!');
    }
}
