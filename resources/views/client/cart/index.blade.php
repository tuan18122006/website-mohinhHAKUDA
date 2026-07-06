@extends('layouts.client')

@section('content')
<div class="card border-0 shadow-sm mb-5">
    <div class="card-header bg-dark text-white fw-bold gundam-brand py-3 fs-5">
        <i class="fa-solid fa-cart-shopping me-2"></i> GIỎ HÀNG CỦA BẠN
    </div>
    <div class="card-body p-0">
        <form action="{{ route('cart.update') }}" method="post">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start ps-4">Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th style="width: 150px;">Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @forelse($cart as $id => $item)
                            @php 
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td class="text-start ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item['image'] ? asset('legacy/uploads/imgproduct/'.$item['image']) : 'https://via.placeholder.com/60' }}" class="rounded border me-3" style="width: 60px; height: 60px; object-fit: contain;">
                                        <span class="fw-bold">{{ $item['name'] }}</span>
                                    </div>
                                </td>
                                <td class="text-primary-custom fw-bold">{{ number_format($item['price'], 0, ',', '.') }}đ</td>
                                <td>
                                    <input type="number" name="quantities[{{ $id }}]" value="{{ $item['quantity'] }}" min="1" class="form-control text-center mx-auto" style="width: 80px;">
                                </td>
                                <td class="text-primary-custom fw-bold">{{ number_format($subtotal, 0, ',', '.') }}đ</td>
                                <td>
                                    <a href="{{ route('cart.remove', $id) }}" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-5 text-muted">
                                    <i class="fa-solid fa-cart-arrow-down fs-1 mb-3 text-secondary"></i><br>
                                    Giỏ hàng của bạn đang trống.<br>
                                    <a href="{{ route('product.index') }}" class="btn btn-outline-primary mt-3"><i class="fa-solid fa-arrow-left me-2"></i>Tiếp tục mua sắm</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($cart) > 0)
                    <tfoot class="border-top border-2">
                        <tr>
                            <td colspan="3" class="text-end fw-bold pt-4 pb-3">
                                <button type="submit" class="btn btn-outline-dark me-3"><i class="fa-solid fa-rotate-right me-2"></i>Cập nhật giỏ hàng</button>
                                <span class="fs-5">TỔNG CỘNG:</span>
                            </td>
                            <td colspan="2" class="text-start text-primary-custom fw-bold fs-4 pt-4 pb-3">{{ number_format($total, 0, ',', '.') }}đ</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </form>
    </div>
    @if(count($cart) > 0)
    <div class="card-footer bg-light text-end py-3">
        <a href="{{ route('product.index') }}" class="btn btn-outline-secondary fw-bold me-2">TIẾP TỤC MUA SẮM</a>
        <a href="{{ route('checkout') }}" class="btn btn-primary-custom px-4 fw-bold text-uppercase">Thanh toán ngay <i class="fa-solid fa-arrow-right ms-2"></i></a>
    </div>
    @endif
</div>
@endsection
