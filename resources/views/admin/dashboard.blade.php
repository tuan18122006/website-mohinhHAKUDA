@extends('layouts.admin')

@section('content')
<h2 class="fw-bold mb-4">TỔNG QUAN HỆ THỐNG</h2>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white h-100">
            <div class="card-body d-flex align-items-center">
                <i class="fa-solid fa-users fs-1 me-4 opacity-50"></i>
                <div>
                    <h5 class="card-title fw-bold">Người dùng</h5>
                    <h2 class="mb-0 fw-bold">{{ $totalUsers }}</h2>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-end">
                <a href="#" class="text-white text-decoration-none small">Chi tiết <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white h-100">
            <div class="card-body d-flex align-items-center">
                <i class="fa-solid fa-box fs-1 me-4 opacity-50"></i>
                <div>
                    <h5 class="card-title fw-bold">Sản phẩm</h5>
                    <h2 class="mb-0 fw-bold">{{ $totalProducts }}</h2>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-end">
                <a href="{{ route('admin.products.index') }}" class="text-white text-decoration-none small">Chi tiết <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-white h-100">
            <div class="card-body d-flex align-items-center">
                <i class="fa-solid fa-cart-shopping fs-1 me-4 opacity-50"></i>
                <div>
                    <h5 class="card-title fw-bold">Đơn hàng</h5>
                    <h2 class="mb-0 fw-bold">{{ $totalOrders }}</h2>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-end">
                <a href="{{ route('admin.orders.index') }}" class="text-white text-decoration-none small">Chi tiết <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-danger text-white h-100">
            <div class="card-body d-flex align-items-center">
                <i class="fa-solid fa-newspaper fs-1 me-4 opacity-50"></i>
                <div>
                    <h5 class="card-title fw-bold">Bài viết</h5>
                    <h2 class="mb-0 fw-bold">{{ $totalArticles }}</h2>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-end">
                <a href="{{ route('admin.articles.index') }}" class="text-white text-decoration-none small">Chi tiết <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
