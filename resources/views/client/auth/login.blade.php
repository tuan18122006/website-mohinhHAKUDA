@extends('layouts.client')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow border-0 mt-5">
            <div class="card-header bg-primary-custom text-white text-center py-3">
                <h4 class="mb-0 gundam-brand">ĐĂNG NHẬP</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 fw-bold py-2">ĐĂNG NHẬP</button>
                </form>
                <div class="text-center mt-4">
                    <span class="text-muted">Chưa có tài khoản?</span> 
                    <a href="{{ route('register') }}" class="text-primary-custom fw-bold text-decoration-none">Đăng ký ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
