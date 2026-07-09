@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">QUẢN LÝ VOUCHER</h2>
    <a href="{{ route('admin.vouchers.create') }}" class="btn btn-primary fw-bold">
        <i class="fa-solid fa-plus me-2"></i>Thêm Voucher
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="py-3 px-4">Mã Code</th>
                        <th class="py-3 px-4">Loại / Giá trị</th>
                        <th class="py-3 px-4">ĐH Tối Thiểu</th>
                        <th class="py-3 px-4">Lượt dùng</th>
                        <th class="py-3 px-4">Hết hạn</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vouchers as $voucher)
                    <tr>
                        <td class="py-3 px-4 fw-bold text-primary">{{ $voucher->code }}</td>
                        <td class="py-3 px-4">
                            @if($voucher->discount_type == 1)
                                Giảm {{ $voucher->discount_value }}% <br>
                                <small class="text-muted">Tối đa: {{ number_format($voucher->max_discount) }}đ</small>
                            @else
                                Giảm {{ number_format($voucher->discount_value) }}đ
                            @endif
                        </td>
                        <td class="py-3 px-4">{{ number_format($voucher->min_order_value) }}đ</td>
                        <td class="py-3 px-4">{{ $voucher->used_count }} / {{ $voucher->usage_limit == 0 ? '∞' : $voucher->usage_limit }}</td>
                        <td class="py-3 px-4">{{ $voucher->expires_at ? $voucher->expires_at->format('d/m/Y') : 'Không giới hạn' }}</td>
                        <td class="py-3 px-4">
                            @if($voucher->is_active)
                                <span class="badge bg-success">Hoạt động</span>
                            @else
                                <span class="badge bg-secondary">Khóa</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-end">
                            <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa mã này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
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
    {{ $vouchers->links() }}
</div>
@endsection
