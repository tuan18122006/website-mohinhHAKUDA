@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">QUẢN LÝ DANH MỤC</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-1"></i> Thêm mới</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Tên danh mục</th>
                        <th>Slug</th>
                        <th>Mô tả</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td class="ps-4">{{ $cat->id }}</td>
                        <td class="fw-bold">{{ $cat->name }}</td>
                        <td>{{ $cat->slug }}</td>
                        <td>{{ Str::limit($cat->description, 50) }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-sm btn-warning"><i class="fa-solid fa-pen-to-square"></i> Sửa</a>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i> Xóa</button>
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
    {{ $categories->links('pagination::bootstrap-5') }}
</div>
@endsection
