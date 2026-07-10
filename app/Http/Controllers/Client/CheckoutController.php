<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('product.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }
        $categories = Category::all();
        $hotProducts = Product::where('is_active', 1)->orderBy('views', 'desc')->take(5)->get();
        return view('client.checkout.index', compact('cart', 'categories', 'hotProducts'));
    }

    public function applyVoucher(Request $request)
    {
        $code = $request->voucher_code;
        if (!$code) {
            session()->forget(['voucher', 'discount']);
            return redirect()->back()->with('success', 'Đã gỡ mã giảm giá.');
        }

        $voucher = \App\Models\Voucher::where('code', $code)->first();
        if (!$voucher || !$voucher->isValid()) {
            return redirect()->back()->with('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn.');
        }

        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        if ($total < $voucher->min_order_value) {
            return redirect()->back()->with('error', 'Đơn hàng chưa đạt giá trị tối thiểu để áp dụng mã này (Tối thiểu ' . number_format($voucher->min_order_value, 0, ',', '.') . 'đ).');
        }

        $discount = 0;
        if ($voucher->discount_type == 1) {
            $discount = ($total * $voucher->discount_value) / 100;
            if ($voucher->max_discount && $discount > $voucher->max_discount) {
                $discount = $voucher->max_discount;
            }
        } else {
            $discount = $voucher->discount_value;
        }

        if ($discount > $total) {
            $discount = $total;
        }

        session()->put('voucher', $voucher);
        session()->put('discount', $discount);

        return redirect()->back()->with('success', 'Áp dụng mã giảm giá thành công!');
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'payment_method' => 'required|in:0,1',
        ]);

        $cart = session()->get('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('product.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $discount = session()->get('discount', 0);
        $voucher = session()->get('voucher');
        $finalTotal = $total - $discount;

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => Auth::check() ? Auth::id() : null,
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'note' => $request->note,
                'total' => $finalTotal,
                'payment_method' => $request->payment_method,
                'status' => 0, // Pending
                'voucher_id' => $voucher ? $voucher->id : null,
                'discount_amount' => $discount,
            ]);

            if ($voucher) {
                $voucher->increment('used_count');
            }

            foreach ($cart as $id => $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);
            }

            DB::commit();

            if ($request->payment_method == 1) {
                return $this->vnpayPayment($order->id, $finalTotal);
            }

            session()->forget(['cart', 'voucher', 'discount']);
            return redirect()->route('home')->with('success', 'Đặt hàng thành công! Mã đơn hàng của bạn là #' . $order->id);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã xảy ra lỗi khi đặt hàng. Vui lòng thử lại.');
        }
    }

    private function vnpayPayment($order_id, $amount)
    {
        $vnp_Url = env('VNPAY_URL');
        $vnp_Returnurl = env('VNPAY_RETURN_URL');
        $vnp_TmnCode = env('VNPAY_TMN_CODE');
        $vnp_HashSecret = env('VNPAY_HASH_SECRET');

        $vnp_TxnRef = $order_id;
        $vnp_OrderInfo = "Thanh toan don hang #" . $order_id;
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = $amount * 100;
        $vnp_Locale = 'vn';
        $vnp_BankCode = 'NCB';
        $vnp_IpAddr = request()->ip();

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash =   hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        return redirect()->away($vnp_Url);
    }

    public function vnpayReturn(Request $request)
    {
        $vnp_SecureHash = $request->vnp_SecureHash;
        $inputData = array();
        foreach ($request->all() as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }
        
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, env('VNPAY_HASH_SECRET'));
        if ($secureHash == $vnp_SecureHash) {
            if ($request->vnp_ResponseCode == '00') {
                $order = Order::find($request->vnp_TxnRef);
                if($order) {
                    $order->update(['status' => 1]); // Paid
                    session()->forget(['cart', 'voucher', 'discount']);
                    return redirect()->route('home')->with('success', 'Thanh toán VNPAY thành công cho đơn hàng #' . $order->id);
                }
            } else {
                $order = Order::find($request->vnp_TxnRef);
                if($order) {
                    $order->update(['status' => 4]); // Cancelled/Failed
                }
                return redirect()->route('home')->with('error', 'Thanh toán VNPAY thất bại hoặc bị hủy.');
            }
        }
        return redirect()->route('home')->with('error', 'Chữ ký VNPAY không hợp lệ.');
    }
}
