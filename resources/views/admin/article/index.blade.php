@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">QUẢN LÝ BÀI VIẾT</h2>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-1"></i> Thêm mới</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 text-start">Bài viết</th>
                        <th>Lượt xem</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articles as $art)
                    <tr>
                        <td class="ps-4 text-start">
                            <div class="d-flex align-items-center">
                                <img src="{{ $art->image ? asset('legacy/uploads/imgarticle/'.$art->image) : 'https://via.placeholder.com/80x50' }}" class="rounded border me-3" style="width: 80px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ Str::limit($art->title, 50) }}</h6>
                                </div>
                            </div>
                        </td>
                        <td>{{ $art->views }}</td>
                        <td>
                            @if($art->is_active)
                                <span class="badge bg-success"><i class="fa-solid fa-check"></i> Hiển thị</span>
                            @else
                                <span class="badge bg-danger"><i class="fa-solid fa-xmark"></i> Ẩn</span>
                            @endif
                        </td>
                        <td>{{ $art->created_at->format('d/m/Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.articles.edit', $art->id) }}" class="btn btn-sm btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form action="{{ route('admin.articles.destroy', $art->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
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
    {{ $articles->links('pagination::bootstrap-5') }}
</div>
@endsection
