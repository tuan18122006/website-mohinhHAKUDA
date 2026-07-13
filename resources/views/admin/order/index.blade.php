@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">QUẢN LÝ ĐƠN HÀNG</h2>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 text-start">Mã ĐH</th>
                        <th class="text-start">Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>PT Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th class="text-end pe-4">Cập nhật TT</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $od)
                    <tr>
                        <td class="ps-4 text-start fw-bold">#{{ $od->id }}</td>
                        <td class="text-start">
                            <div class="fw-bold">{{ $od->name }}</div>
                            <div class="small text-muted"><i class="fa-solid fa-phone me-1"></i>{{ $od->phone }}</div>
                        </td>
                        <td class="fw-bold text-danger">{{ number_format($od->total, 0, ',', '.') }}đ</td>
                        <td>
                            @if($od->payment_method == 1)
                                <span class="badge bg-primary">VNPAY</span>
                            @else
                                <span class="badge bg-secondary">COD</span>
                            @endif
                        </td>
                        <td>
                            @if($od->status == 0)
                                <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                            @elseif($od->status == 1)
                                <span class="badge bg-info text-dark">Đã thanh toán</span>
                            @elseif($od->status == 2)
                                <span class="badge bg-primary">Đang giao</span>
                            @elseif($od->status == 3)
                                <span class="badge bg-success">Hoàn thành</span>
                            @else
                                <span class="badge bg-danger">Đã hủy</span>
                            @endif
                        </td>
                        <td>{{ $od->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.orders.updateStatus', $od->id) }}" method="POST" class="d-flex justify-content-end">
                                @csrf
                                <select name="status" class="form-select form-select-sm me-2" style="width: auto;">
                                    <option value="0" {{ $od->status == 0 ? 'selected' : '' }}>Chờ xác nhận</option>
                                    <option value="1" {{ $od->status == 1 ? 'selected' : '' }}>Đã thanh toán</option>
                                    <option value="2" {{ $od->status == 2 ? 'selected' : '' }}>Đang giao</option>
                                    <option value="3" {{ $od->status == 3 ? 'selected' : '' }}>Hoàn thành</option>
                                    <option value="4" {{ $od->status == 4 ? 'selected' : '' }}>Đã hủy</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Lưu</button>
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
    {{ $orders->links('pagination::bootstrap-5') }}
</div>
@endsection
