@extends('layouts.client')

@section('banner')
<!-- BANNERS -->
<div id="heroCarousel" class="carousel slide shadow-sm overflow-hidden" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active" style="background-image: url('{{ asset('legacy/uploads/imgbanner/banner_1.png') }}'); background-size: cover; background-position: center;">
            <div style="backdrop-filter: blur(15px); background-color: rgba(0,0,0,0.4); width: 100%; height: 550px; display: flex; justify-content: center;">
                <img src="{{ asset('legacy/uploads/imgbanner/banner_1.png') }}" style="height: 100%; max-width: 100%; object-fit: contain;" alt="Banner 1">
            </div>
        </div>
        <div class="carousel-item" style="background-image: url('{{ asset('legacy/uploads/imgbanner/banner_2.png') }}'); background-size: cover; background-position: center;">
            <div style="backdrop-filter: blur(15px); background-color: rgba(0,0,0,0.4); width: 100%; height: 550px; display: flex; justify-content: center;">
                <img src="{{ asset('legacy/uploads/imgbanner/banner_2.png') }}" style="height: 100%; max-width: 100%; object-fit: contain;" alt="Banner 2">
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
@endsection

@section('content')
<!-- HOT PRODUCTS -->
<div class="d-flex justify-content-between align-items-center border-bottom border-danger border-2 pb-2 mb-4">
    <h3 class="gundam-brand m-0">SẢN PHẨM <span class="text-primary-custom">HOT</span></h3>
    <a href="{{ route('product.index') }}" class="text-decoration-none text-dark fw-bold">Xem tất cả <i class="fa-solid fa-angle-right"></i></a>
</div>
<div class="row g-4 mb-5">
    @foreach($hotProducts as $sp)
    <div class="col-md-3 col-6">
        <div class="product-card h-100 d-flex flex-column">
            <a href="{{ route('product.show', $sp->slug) }}" class="product-img-wrapper">
                <img src="{{ $sp->image ? asset('legacy/uploads/imgproduct/'.$sp->image) : 'https://via.placeholder.com/300' }}" alt="{{ $sp->name }}">
            </a>
            <div class="p-3 d-flex flex-column flex-grow-1">
                <h6 class="fw-bold mb-2 text-truncate">
                    <a href="{{ route('product.show', $sp->slug) }}" class="text-dark text-decoration-none">{{ $sp->name }}</a>
                </h6>
                <div class="mt-auto">
                    @if($sp->price_sale)
                        <span class="text-primary-custom fw-bold fs-5">{{ number_format($sp->price_sale, 0, ',', '.') }}đ</span>
                        <small class="text-muted text-decoration-line-through ms-2">{{ number_format($sp->price, 0, ',', '.') }}đ</small>
                    @else
                        <span class="text-primary-custom fw-bold fs-5">{{ number_format($sp->price, 0, ',', '.') }}đ</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- NEW PRODUCTS -->
<div class="d-flex justify-content-between align-items-center border-bottom border-dark border-2 pb-2 mb-4">
    <h3 class="gundam-brand m-0">SẢN PHẨM <span class="text-dark">MỚI</span></h3>
    <a href="{{ route('product.index') }}" class="text-decoration-none text-dark fw-bold">Xem tất cả <i class="fa-solid fa-angle-right"></i></a>
</div>
<div class="row g-4 mb-5">
    @foreach($newProducts as $sp)
    <div class="col-md-3 col-6">
        <div class="product-card h-100 d-flex flex-column">
            <a href="{{ route('product.show', $sp->slug) }}" class="product-img-wrapper">
                <img src="{{ $sp->image ? asset('legacy/uploads/imgproduct/'.$sp->image) : 'https://via.placeholder.com/300' }}" alt="{{ $sp->name }}">
            </a>
            <div class="p-3 d-flex flex-column flex-grow-1">
                <h6 class="fw-bold mb-2 text-truncate">
                    <a href="{{ route('product.show', $sp->slug) }}" class="text-dark text-decoration-none">{{ $sp->name }}</a>
                </h6>
                <div class="mt-auto">
                    @if($sp->price_sale)
                        <span class="text-primary-custom fw-bold fs-5">{{ number_format($sp->price_sale, 0, ',', '.') }}đ</span>
                    @else
                        <span class="text-primary-custom fw-bold fs-5">{{ number_format($sp->price, 0, ',', '.') }}đ</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- TIN TỨC -->
<div class="d-flex justify-content-between align-items-center border-bottom border-danger border-2 pb-2 mb-4">
    <h3 class="gundam-brand m-0">TIN TỨC <span class="text-primary-custom">MỚI</span></h3>
    <a href="{{ route('article.index') }}" class="text-decoration-none text-dark fw-bold">Xem tất cả <i class="fa-solid fa-angle-right"></i></a>
</div>
<div class="row g-4 mb-4">
    @foreach($articles as $art)
    <div class="col-md-6">
        <div class="card border-0 shadow-sm flex-md-row h-md-250">
            <img src="{{ $art->image ? asset('legacy/uploads/imgarticle/'.$art->image) : 'https://via.placeholder.com/200x250' }}" class="card-img-left flex-auto d-none d-md-block" style="width: 200px; object-fit: cover;">
            <div class="card-body d-flex flex-column align-items-start">
                <h5 class="mb-2 fw-bold">
                    <a class="text-dark text-decoration-none" href="{{ route('article.show', $art->slug) }}">{{ $art->title }}</a>
                </h5>
                <div class="mb-1 text-muted small">{{ $art->created_at->format('d/m/Y') }}</div>
                <p class="card-text mb-auto text-secondary">{{ Str::limit($art->summary, 80) }}</p>
                <a href="{{ route('article.show', $art->slug) }}" class="text-primary-custom fw-bold text-decoration-none">Đọc tiếp <i class="fa-solid fa-arrow-right fs-6"></i></a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
