@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">QUẢN LÝ SẢN PHẨM</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-1"></i> Thêm mới</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 text-start">Sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá bán</th>
                        <th>Khuyến mãi</th>
                        <th>Tồn kho</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $sp)
                    <tr>
                        <td class="ps-4 text-start">
                            <div class="d-flex align-items-center">
                                <img src="{{ $sp->image ? asset('legacy/uploads/imgproduct/'.$sp->image) : 'https://via.placeholder.com/50' }}" class="rounded border me-3" style="width: 50px; height: 50px; object-fit: contain;">
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ Str::limit($sp->name, 40) }}</h6>
                                    <small class="text-muted">Lượt xem: {{ $sp->views }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-secondary">{{ $sp->category->name ?? 'N/A' }}</span></td>
                        <td class="fw-bold text-dark">{{ number_format($sp->price, 0, ',', '.') }}đ</td>
                        <td class="fw-bold text-danger">{{ $sp->price_sale ? number_format($sp->price_sale, 0, ',', '.') . 'đ' : '-' }}</td>
                        <td>{{ $sp->stock }}</td>
                        <td>
                            @if($sp->is_active)
                                <span class="badge bg-success"><i class="fa-solid fa-check"></i> Hiển thị</span>
                            @else
                                <span class="badge bg-danger"><i class="fa-solid fa-xmark"></i> Ẩn</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.products.edit', $sp->id) }}" class="btn btn-sm btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form action="{{ route('admin.products.destroy', $sp->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-4">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
@endsection
