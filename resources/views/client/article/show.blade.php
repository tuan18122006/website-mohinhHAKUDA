@extends('layouts.client')

@section('content')
<nav aria-label="breadcrumb" class="bg-white p-3 rounded shadow-sm mb-4">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark"><i class="fa-solid fa-house"></i> Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ route('article.index') }}" class="text-decoration-none text-dark">Tin tức</a></li>
        <li class="breadcrumb-item active text-primary-custom fw-bold" aria-current="page">{{ Str::limit($article->title, 50) }}</li>
    </ol>
</nav>

<div class="row">
    <!-- CONTENT -->
    <div class="col-md-9 mb-4">
        <div class="card border-0 shadow-sm p-4">
            <h2 class="gundam-brand fw-bold mb-3">{{ $article->title }}</h2>
            <div class="d-flex align-items-center mb-4 text-muted small border-bottom pb-3">
                <i class="fa-regular fa-calendar me-2"></i> {{ $article->created_at->format('d/m/Y H:i') }}
                <span class="mx-3">|</span>
                <i class="fa-regular fa-eye me-2"></i> {{ $article->views }} lượt xem
            </div>

            @if($article->summary)
                <p class="fw-bold fs-5 text-secondary lh-base mb-4 border-start border-4 border-danger ps-3">{{ $article->summary }}</p>
            @endif

            <div class="article-content lh-lg" style="font-size: 1.1rem; color: #333;">
                {!! $article->content !!}
            </div>

            <div class="mt-5 border-top pt-4">
                <div class="d-flex align-items-center">
                    <span class="fw-bold me-3">Chia sẻ:</span>
                    <a href="#" class="btn btn-outline-primary btn-sm me-2"><i class="fa-brands fa-facebook-f"></i> Facebook</a>
                    <a href="#" class="btn btn-outline-info btn-sm"><i class="fa-brands fa-twitter"></i> Twitter</a>
                </div>
            </div>
        </div>
    </div>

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
</div>
@endsection
