@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">SỬA VOUCHER</h2>
    <a href="{{ route('admin.vouchers.index') }}" class="btn btn-secondary fw-bold">
        <i class="fa-solid fa-arrow-left me-2"></i>Quay lại
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.vouchers.update', $voucher) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Mã Voucher (Code)</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code', $voucher->code) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Trạng thái</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active', $voucher->is_active) == 1 ? 'selected' : '' }}>Hoạt động</option>
                        <option value="0" {{ old('is_active', $voucher->is_active) == 0 ? 'selected' : '' }}>Khóa</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Hạn sử dụng</label>
                    <input type="date" name="expires_at" class="form-control" value="{{ old('expires_at', $voucher->expires_at ? $voucher->expires_at->format('Y-m-d') : '') }}">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Loại giảm giá</label>
                    <select name="discount_type" class="form-select">
                        <option value="1" {{ old('discount_type', $voucher->discount_type) == 1 ? 'selected' : '' }}>Giảm theo phần trăm (%)</option>
                        <option value="2" {{ old('discount_type', $voucher->discount_type) == 2 ? 'selected' : '' }}>Giảm theo số tiền (VNĐ)</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Giá trị giảm</label>
                    <input type="number" name="discount_value" class="form-control" value="{{ old('discount_value', $voucher->discount_value) }}" required min="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Đơn tối thiểu (VNĐ)</label>
                    <input type="number" name="min_order_value" class="form-control" value="{{ old('min_order_value', $voucher->min_order_value) }}" required min="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Giảm tối đa (VNĐ) - Dành cho %</label>
                    <input type="number" name="max_discount" class="form-control" value="{{ old('max_discount', $voucher->max_discount) }}" min="0" placeholder="Để trống nếu không giới hạn">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Giới hạn lượt dùng (0 = Không giới hạn)</label>
                    <input type="number" name="usage_limit" class="form-control" value="{{ old('usage_limit', $voucher->usage_limit) }}" required min="0">
                </div>
            </div>
            <button type="submit" class="btn btn-primary fw-bold px-4 py-2 mt-3">Lưu thay đổi</button>
        </form>
    </div>
</div>
@endsection
