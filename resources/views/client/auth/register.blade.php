@extends('layouts.client')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0 mt-5">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0 gundam-brand">ĐĂNG KÝ TÀI KHOẢN</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('register') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Họ và tên</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mật khẩu</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nhập lại Mật khẩu</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-dark w-100 fw-bold py-2 mt-3">ĐĂNG KÝ</button>
                </form>
                <div class="text-center mt-4">
                    <span class="text-muted">Đã có tài khoản?</span> 
                    <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-none border-bottom border-dark">Đăng nhập</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
