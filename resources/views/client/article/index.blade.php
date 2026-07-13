@extends('layouts.client')

@section('content')
<div class="row">
    <!-- SIDEBAR -->
    <div class="col-md-3 mb-4">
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
        <div class="d-flex justify-content-between align-items-center border-bottom border-dark border-2 pb-2 mb-4">
            <h4 class="gundam-brand m-0">TIN TỨC <span class="text-primary-custom">GUNDAM</span></h4>
        </div>

        <div class="row g-4">
            @forelse($articles as $art)
            <div class="col-12">
                <div class="card border-0 shadow-sm flex-md-row h-md-250 mb-2">
                    <img src="{{ $art->image ? asset('legacy/uploads/imgarticle/'.$art->image) : 'https://via.placeholder.com/250' }}" class="card-img-left flex-auto d-none d-md-block" style="width: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column align-items-start">
                        <h4 class="mb-2 fw-bold">
                            <a class="text-dark text-decoration-none hover-primary" href="{{ route('article.show', $art->slug) }}">{{ $art->title }}</a>
                        </h4>
                        <div class="mb-3 text-muted small"><i class="fa-regular fa-calendar me-1"></i> {{ $art->created_at->format('d/m/Y') }} <span class="mx-2">|</span> <i class="fa-regular fa-eye me-1"></i> {{ $art->views }} lượt xem</div>
                        <p class="card-text mb-auto text-secondary lh-lg">{{ $art->summary }}</p>
                        <a href="{{ route('article.show', $art->slug) }}" class="btn btn-outline-dark btn-sm mt-3 fw-bold">Đọc tiếp <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fa-regular fa-newspaper fs-1 text-muted mb-3"></i>
                <p class="text-muted">Chưa có bài viết nào.</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
