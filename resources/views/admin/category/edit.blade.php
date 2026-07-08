@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">SỬA DANH MỤC</h2>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary fw-bold"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Tên danh mục <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Mô tả</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-warning fw-bold text-dark"><i class="fa-solid fa-save me-1"></i> CẬP NHẬT DANH MỤC</button>
        </form>
    </div>
</div>
@endsection
