@extends('layouts.client')

@section('content')
<div class="row">
    <!-- FORM ĐẶT HÀNG -->
    <div class="col-md-7 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-bold gundam-brand py-3 fs-5">
                <i class="fa-solid fa-truck-fast me-2"></i> THÔNG TIN GIAO HÀNG
            </div>
            <div class="card-body p-4">
                <form action="{{ route('checkout.process') }}" method="post" id="checkoutForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Họ và tên người nhận</label>
                        <input type="text" name="name" class="form-control" required value="{{ Auth::check() ? Auth::user()->name : old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" required value="{{ Auth::check() ? Auth::user()->phone : old('phone') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Địa chỉ giao hàng chi tiết</label>
                        <textarea name="address" class="form-control" rows="3" required>{{ Auth::check() ? Auth::user()->address : old('address') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Ghi chú đơn hàng (tùy chọn)</label>
                        <textarea name="note" class="form-control" rows="2">{{ old('note') }}</textarea>
                    </div>

                    <h5 class="fw-bold border-bottom pb-2 mb-3">Phương thức thanh toán</h5>
                    <div class="form-check mb-3 p-3 border rounded">
                        <input class="form-check-input ms-1 me-3" type="radio" name="payment_method" id="payment0" value="0" checked>
                        <label class="form-check-label fw-bold" for="payment0">
                            Thanh toán khi nhận hàng (COD)
                            <div class="text-muted small fw-normal mt-1">Phí thu hộ tùy thuộc vào đơn vị vận chuyển.</div>
                        </label>
                    </div>
                    <div class="form-check mb-4 p-3 border rounded">
                        <input class="form-check-input ms-1 me-3" type="radio" name="payment_method" id="payment1" value="1">
                        <label class="form-check-label fw-bold text-primary" for="payment1">
                            Thanh toán trực tuyến VNPAY
                            <div class="text-muted small fw-normal mt-1">Thanh toán an toàn qua cổng VNPAY bằng thẻ ATM, Visa, MasterCard...</div>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary-custom btn-lg w-100 fw-bold py-3 text-uppercase">
                        HOÀN TẤT ĐẶT HÀNG <i class="fa-solid fa-check ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- TÓM TẮT ĐƠN HÀNG -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
            <div class="card-header bg-primary-custom text-white fw-bold gundam-brand py-3 fs-5">
                <i class="fa-solid fa-receipt me-2"></i> TÓM TẮT ĐƠN HÀNG
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php $total += $item['price'] * $item['quantity']; @endphp
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center w-75">
                                <img src="{{ $item['image'] ? asset('legacy/uploads/imgproduct/'.$item['image']) : 'https://via.placeholder.com/60' }}" class="rounded border me-3" style="width: 50px; height: 50px; object-fit: contain;">
                                <div>
                                    <h6 class="mb-0 fw-bold small text-truncate">{{ $item['name'] }}</h6>
                                    <small class="text-muted">SL: {{ $item['quantity'] }}</small>
                                </div>
                            </div>
                            <span class="text-primary-custom fw-bold">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body p-3 border-bottom bg-white">
                <form action="{{ route('checkout.voucher') }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="voucher_code" class="form-control text-uppercase" placeholder="Nhập mã giảm giá..." value="{{ session('voucher') ? session('voucher')->code : '' }}">
                    @if(session('voucher'))
                        <button type="submit" class="btn btn-danger fw-bold text-nowrap">Gỡ mã</button>
                    @else
                        <button type="submit" class="btn btn-dark fw-bold text-nowrap">Áp dụng</button>
                    @endif
                </form>
            </div>
            <div class="card-footer bg-light p-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted fw-bold">Tạm tính:</span>
                    <span class="fw-bold">{{ number_format($total, 0, ',', '.') }}đ</span>
                </div>
                @if(session('discount') && session('discount') > 0)
                <div class="d-flex justify-content-between mb-2 text-success">
                    <span class="fw-bold">Giảm giá ({{ session('voucher')->code }}):</span>
                    <span class="fw-bold">-{{ number_format(session('discount'), 0, ',', '.') }}đ</span>
                </div>
                @endif
                <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                    <span class="text-muted fw-bold">Phí vận chuyển:</span>
                    <span class="fw-bold text-success">Miễn phí</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold fs-5">TỔNG CỘNG:</span>
                    @php $finalTotal = $total - session('discount', 0); @endphp
                    <span class="text-primary-custom fw-bold fs-3">{{ number_format($finalTotal > 0 ? $finalTotal : 0, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
