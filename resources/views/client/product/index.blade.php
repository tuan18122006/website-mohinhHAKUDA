@extends('layouts.client')

@section('content')
<div class="row">
    <!-- SIDEBAR -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white fw-bold gundam-brand py-3">
                <i class="fa-solid fa-list me-2"></i> DANH MỤC SẢN PHẨM
            </div>
            <ul class="list-group list-group-flush sidebar-menu">
                <li class="list-group-item {{ !request('category') ? 'text-primary-custom fw-bold' : '' }}">
                    <a href="{{ route('product.index') }}" class="text-decoration-none text-inherit d-block">Tất cả sản phẩm</a>
                </li>
                @foreach($categories as $dm)
                <li class="list-group-item {{ request('category') == $dm->slug ? 'text-primary-custom fw-bold' : '' }}">
                    <a href="{{ route('product.index', ['category' => $dm->slug]) }}" class="text-decoration-none text-inherit d-block">
                        {{ $dm->name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary-custom text-white fw-bold gundam-brand py-3">
                <i class="fa-solid fa-fire me-2"></i> SẢN PHẨM HOT
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($hotProducts as $sp)
                    <li class="list-group-item d-flex align-items-center py-3">
                        <img src="{{ $sp->image ? asset('legacy/uploads/imgproduct/'.$sp->image) : 'https://via.placeholder.com/60' }}" class="rounded me-3 border" style="width: 60px; height: 60px; object-fit: contain;">
                        <div>
                            <a href="{{ route('product.show', $sp->slug) }}" class="text-dark text-decoration-none fw-bold small d-block mb-1">{{ Str::limit($sp->name, 35) }}</a>
                            <span class="text-primary-custom fw-bold small">{{ number_format($sp->price_sale ?? $sp->price, 0, ',', '.') }}đ</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
            <h4 class="gundam-brand m-0">
                @if(request('kyw'))
                    Kết quả tìm kiếm cho: "<span class="text-primary-custom">{{ request('kyw') }}</span>"
                @elseif(request('category'))
                    Danh mục: <span class="text-primary-custom">{{ $categories->where('slug', request('category'))->first()->name ?? '' }}</span>
                @else
                    TẤT CẢ <span class="text-primary-custom">SẢN PHẨM</span>
                @endif
            </h4>
        </div>

        <div class="row g-4">
            @forelse($products as $sp)
            <div class="col-md-4 col-6">
                <div class="product-card h-100 d-flex flex-column">
                    <a href="{{ route('product.show', $sp->slug) }}" class="product-img-wrapper">
                        @if($sp->price_sale)
                            <span class="position-absolute top-0 start-0 badge bg-danger m-2 z-1">-{{ round((1 - $sp->price_sale / $sp->price) * 100) }}%</span>
                        @endif
                        <img src="{{ $sp->image ? asset('legacy/uploads/imgproduct/'.$sp->image) : 'https://via.placeholder.com/300' }}" alt="{{ $sp->name }}">
                    </a>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold mb-2">
                            <a href="{{ route('product.show', $sp->slug) }}" class="text-dark text-decoration-none">{{ $sp->name }}</a>
                        </h6>
                        <div class="mt-auto mb-3">
                            @if($sp->price_sale)
                                <span class="text-primary-custom fw-bold fs-5">{{ number_format($sp->price_sale, 0, ',', '.') }}đ</span>
                                <small class="text-muted text-decoration-line-through d-block">{{ number_format($sp->price, 0, ',', '.') }}đ</small>
                            @else
                                <span class="text-primary-custom fw-bold fs-5">{{ number_format($sp->price, 0, ',', '.') }}đ</span>
                            @endif
                        </div>
                        <form action="{{ route('cart.add') }}" method="post" class="mt-auto">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $sp->id }}">
                            <button type="submit" class="btn btn-outline-dark w-100 fw-bold"><i class="fa-solid fa-cart-plus me-1"></i> THÊM VÀO GIỎ</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-box-open fs-1 text-muted mb-3"></i>
                <p class="text-muted">Không tìm thấy sản phẩm nào.</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
