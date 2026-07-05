@extends('layouts.client')

@section('content')
<nav aria-label="breadcrumb" class="bg-white p-3 rounded shadow-sm mb-4">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark"><i class="fa-solid fa-house"></i> Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ route('product.index') }}" class="text-decoration-none text-dark">Sản phẩm</a></li>
        <li class="breadcrumb-item"><a href="{{ route('product.index', ['category' => $product->category->slug]) }}" class="text-decoration-none text-dark">{{ $product->category->name }}</a></li>
        <li class="breadcrumb-item active text-primary-custom fw-bold" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<div class="row mb-5">
    <!-- HÌNH ẢNH SẢN PHẨM -->
    <div class="col-md-5 mb-4 mb-md-0">
        <div class="card border-0 shadow-sm p-2 h-100 d-flex justify-content-center align-items-center bg-white">
            <img src="{{ $product->image ? asset('legacy/uploads/imgproduct/'.$product->image) : 'https://via.placeholder.com/500' }}" class="img-fluid" alt="{{ $product->name }}">
        </div>
    </div>

    <!-- THÔNG TIN SẢN PHẨM -->
    <div class="col-md-7">
        <h2 class="gundam-brand fw-bold mb-3">{{ $product->name }}</h2>
        
        <div class="d-flex align-items-center mb-3">
            <span class="badge bg-dark me-2 fs-6 py-2 px-3">{{ $product->category->name }}</span>
            <span class="text-muted small"><i class="fa-solid fa-eye me-1"></i> {{ $product->views }} lượt xem</span>
        </div>

        <div class="bg-light p-4 rounded mb-4 border border-1 border-light">
            @if($product->price_sale)
                <h2 class="text-primary-custom fw-bold mb-0">{{ number_format($product->price_sale, 0, ',', '.') }}đ</h2>
                <div class="text-muted text-decoration-line-through fs-5">{{ number_format($product->price, 0, ',', '.') }}đ</div>
            @else
                <h2 class="text-primary-custom fw-bold mb-0">{{ number_format($product->price, 0, ',', '.') }}đ</h2>
            @endif
        </div>

        <p class="mb-4 text-secondary lh-lg">{{ $product->summary }}</p>

        <form action="{{ route('cart.add') }}" method="post" class="p-4 border rounded bg-white shadow-sm">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            
            <div class="d-flex align-items-center mb-3">
                <span class="fw-bold me-3">Tình trạng:</span>
                @if($product->stock > 0)
                    <span class="badge bg-success fs-6"><i class="fa-solid fa-check me-1"></i> Còn hàng</span>
                @else
                    <span class="badge bg-danger fs-6"><i class="fa-solid fa-xmark me-1"></i> Hết hàng</span>
                @endif
            </div>

            @if($product->stock > 0)
                <button type="submit" class="btn btn-primary-custom btn-lg w-100 fw-bold py-3 fs-5 mt-3 shadow-sm text-uppercase">
                    <i class="fa-solid fa-cart-shopping me-2"></i> THÊM VÀO GIỎ HÀNG
                </button>
            @endif
        </form>

        <div class="mt-4 border p-3 rounded bg-white">
            <div class="d-flex mb-2"><i class="fa-solid fa-truck-fast text-primary-custom mt-1 me-3 fs-5"></i> Giao hàng toàn quốc. Freeship cho đơn từ 1.500.000đ</div>
            <div class="d-flex mb-2"><i class="fa-solid fa-box-open text-primary-custom mt-1 me-3 fs-5"></i> Đóng gói 3 lớp chống sốc siêu an toàn</div>
            <div class="d-flex"><i class="fa-solid fa-award text-primary-custom mt-1 me-3 fs-5"></i> Cam kết 100% chính hãng Bandai Nhật Bản</div>
        </div>
    </div>
</div>

<!-- CHI TIẾT SẢN PHẨM -->
<div class="card border-0 shadow-sm mb-5">
    <div class="card-header bg-dark text-white fw-bold gundam-brand py-3 fs-5">
        <i class="fa-solid fa-circle-info me-2"></i> CHI TIẾT SẢN PHẨM
    </div>
    <div class="card-body p-4 lh-lg">
        {!! $product->description ?? 'Đang cập nhật thông tin chi tiết.' !!}
    </div>
</div>

<!-- SẢN PHẨM LIÊN QUAN -->
@if($relatedProducts->count() > 0)
<div class="d-flex justify-content-between align-items-center border-bottom border-dark border-2 pb-2 mb-4">
    <h3 class="gundam-brand m-0">SẢN PHẨM <span class="text-primary-custom">CÙNG LOẠI</span></h3>
</div>
<div class="row g-4 mb-5">
    @foreach($relatedProducts as $sp)
    <div class="col-md-3 col-6">
        <div class="product-card h-100 d-flex flex-column">
            <a href="{{ route('product.show', $sp->slug) }}" class="product-img-wrapper">
                <img src="{{ $sp->image ? asset('legacy/uploads/imgproduct/'.$sp->image) : 'https://via.placeholder.com/300' }}" alt="{{ $sp->name }}">
            </a>
            <div class="p-3 d-flex flex-column flex-grow-1">
                <h6 class="fw-bold mb-2">
                    <a href="{{ route('product.show', $sp->slug) }}" class="text-dark text-decoration-none">{{ $sp->name }}</a>
                </h6>
                <div class="mt-auto mb-3">
                    <span class="text-primary-custom fw-bold fs-5">{{ number_format($sp->price_sale ?? $sp->price, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
