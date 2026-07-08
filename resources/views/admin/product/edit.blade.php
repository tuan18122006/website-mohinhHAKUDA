@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">SỬA SẢN PHẨM</h2>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary fw-bold"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả ngắn</label>
                        <textarea name="summary" class="form-control" rows="3">{{ old('summary', $product->summary) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả chi tiết</label>
                        <textarea name="description" class="form-control" rows="8">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3 border p-3 rounded bg-light text-center">
                        <label class="form-label fw-bold d-block">Hình ảnh hiện tại</label>
                        <img src="{{ $product->image ? asset('legacy/uploads/imgproduct/'.$product->image) : 'https://via.placeholder.com/150' }}" class="img-thumbnail mb-2" style="max-height: 150px;">
                        <input type="file" name="image" class="form-control mt-2" accept="image/*">
                        <small class="text-muted">Chọn ảnh mới để thay thế ảnh cũ.</small>
                    </div>

                    <div class="mb-3 border p-3 rounded bg-light">
                        <label class="form-label fw-bold">Trạng thái</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $product->is_active == 1 ? 'selected' : '' }}>Hiển thị</option>
                            <option value="0" {{ $product->is_active == 0 ? 'selected' : '' }}>Ẩn</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Danh mục <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" required min="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Giá khuyến mãi (VNĐ)</label>
                        <input type="number" name="price_sale" class="form-control" value="{{ old('price_sale', $product->price_sale) }}" min="0">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Số lượng tồn kho</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0">
                    </div>
                </div>
            </div>
            
            <hr>
            <div class="text-end">
                <button type="submit" class="btn btn-warning fw-bold text-dark px-5"><i class="fa-solid fa-save me-1"></i> CẬP NHẬT SẢN PHẨM</button>
            </div>
        </form>
    </div>
</div>
@endsection
