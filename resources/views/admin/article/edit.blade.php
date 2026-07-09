@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">SỬA BÀI VIẾT</h2>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary fw-bold"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tóm tắt</label>
                        <textarea name="summary" class="form-control" rows="3">{{ old('summary', $article->summary) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nội dung chi tiết</label>
                        <textarea name="content" class="form-control" rows="10">{{ old('content', $article->content) }}</textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3 border p-3 rounded bg-light text-center">
                        <label class="form-label fw-bold d-block">Hình ảnh hiện tại</label>
                        <img src="{{ $article->image ? asset('legacy/uploads/imgarticle/'.$article->image) : 'https://via.placeholder.com/150' }}" class="img-thumbnail mb-2" style="max-height: 150px;">
                        <input type="file" name="image" class="form-control mt-2" accept="image/*">
                        <small class="text-muted">Chọn ảnh mới để thay thế ảnh cũ.</small>
                    </div>

                    <div class="mb-3 border p-3 rounded bg-light">
                        <label class="form-label fw-bold">Trạng thái</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $article->is_active == 1 ? 'selected' : '' }}>Hiển thị</option>
                            <option value="0" {{ $article->is_active == 0 ? 'selected' : '' }}>Ẩn</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <hr>
            <div class="text-end">
                <button type="submit" class="btn btn-warning fw-bold text-dark px-5"><i class="fa-solid fa-save me-1"></i> CẬP NHẬT BÀI VIẾT</button>
            </div>
        </form>
    </div>
</div>
@endsection
