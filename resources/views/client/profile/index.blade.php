@extends('layouts.client')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-bold gundam-brand py-3 fs-5">
                <i class="fa-solid fa-user me-2"></i> THÔNG TIN CÁ NHÂN
            </div>
            <div class="card-body p-4">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Họ và tên</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Địa chỉ</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 fw-bold py-2">LƯU THÔNG TIN</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-bold gundam-brand py-3 fs-5">
                <i class="fa-solid fa-box-open me-2"></i> LỊCH SỬ ĐƠN HÀNG
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4">Mã ĐH</th>
                                <th class="py-3 px-4">Ngày Đặt</th>
                                <th class="py-3 px-4">Tổng Tiền</th>
                                <th class="py-3 px-4">Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td class="py-3 px-4 fw-bold text-primary-custom">#{{ $order->id }}</td>
                                <td class="py-3 px-4">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3 px-4 fw-bold text-danger">{{ number_format($order->total, 0, ',', '.') }}đ</td>
                                <td class="py-3 px-4">
                                    @if($order->status == 0)
                                        <span class="badge bg-warning text-dark">Chờ Xử Lý</span>
                                    @elseif($order->status == 1)
                                        <span class="badge bg-info">Đã Thanh Toán</span>
                                    @elseif($order->status == 2)
                                        <span class="badge bg-primary">Đang Giao</span>
                                    @elseif($order->status == 3)
                                        <span class="badge bg-success">Hoàn Thành</span>
                                    @else
                                        <span class="badge bg-danger">Đã Hủy</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="fa-solid fa-inbox fs-1 mb-3 text-light"></i><br>
                                    Bạn chưa có đơn hàng nào.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
