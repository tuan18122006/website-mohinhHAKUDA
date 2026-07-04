<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB HAKUDA - Mô hình Gundam Chính Hãng</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #d80000;
            --primary-hover: #b30000;
            --bg-light: #f8f9fa;
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-light); color: #333; }
        .gundam-brand { font-weight: 900; letter-spacing: 1px; }
        .text-primary-custom { color: var(--primary-color) !important; }
        .bg-primary-custom { background-color: var(--primary-color) !important; }
        .btn-primary-custom { background-color: var(--primary-color); border-color: var(--primary-color); color: #fff; }
        .btn-primary-custom:hover { background-color: var(--primary-hover); border-color: var(--primary-hover); color: #fff; }
        
        .navbar-custom { background-color: #ffffff; border-bottom: 2px solid var(--primary-color); box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .nav-link { font-weight: 600; color: #444 !important; text-transform: uppercase; padding: 15px 20px !important; }
        .nav-link:hover { color: var(--primary-color) !important; }
        
        .product-card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: none; border-radius: 8px; overflow: hidden; background: #fff; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .product-img-wrapper { position: relative; padding-top: 100%; background: #fff; display: block; }
        .product-img-wrapper img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain; padding: 15px; }
        
        .sidebar-menu .list-group-item { border: none; border-bottom: 1px solid #eee; padding: 12px 20px; font-weight: 500; }
        .sidebar-menu .list-group-item:hover { background-color: var(--bg-light); color: var(--primary-color); }
        
        .footer { background-color: #111; color: #ccc; border-top: 4px solid var(--primary-color); }
        .footer h5 { color: #fff; font-weight: bold; border-bottom: 2px solid var(--primary-color); display: inline-block; padding-bottom: 5px; margin-bottom: 20px; }
        .footer a { color: #aaa; text-decoration: none; transition: color 0.2s; }
        .footer a:hover { color: var(--primary-color); }
    </style>
</head>
<body>
    <!-- HEADER TOP -->
    <div class="bg-dark text-white py-1 small">
        <div class="container d-flex justify-content-between">
            <div><i class="fa-solid fa-phone me-1 text-primary-custom"></i> Hotline: 0123.456.789</div>
            <div>
                @auth
                    @if(Auth::user()->role == 1)
                        <a href="{{ route('admin.dashboard') }}" class="text-warning text-decoration-none me-3 fw-bold"><i class="fa-solid fa-gauge-high"></i> Admin Panel</a>
                    @endif
                    <span class="me-3"><i class="fa-solid fa-user me-1"></i> Chào, {{ Auth::user()->name }}</span>
                    <a href="{{ route('logout') }}" class="text-white text-decoration-none"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                @else
                    <a href="{{ route('login') }}" class="text-white text-decoration-none me-3"><i class="fa-solid fa-right-to-bracket"></i> Đăng nhập</a>
                    <a href="{{ route('register') }}" class="text-white text-decoration-none"><i class="fa-solid fa-user-plus"></i> Đăng ký</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- HEADER MAIN -->
    <header class="py-3 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center text-md-start mb-3 mb-md-0">
                    <a href="{{ route('home') }}" class="text-decoration-none">
                        <h1 class="m-0 gundam-brand text-dark fs-2">WEB <span class="text-primary-custom">HAKUDA</span></h1>
                    </a>
                </div>
                <div class="col-md-6 mb-3 mb-md-0">
                    <form action="{{ route('product.index') }}" method="get">
                        <div class="input-group border rounded-pill overflow-hidden">
                            <input type="text" name="kyw" class="form-control border-0 px-4" placeholder="Tìm kiếm mô hình Gundam...">
                            <button type="submit" class="btn btn-primary-custom px-4"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </form>
                </div>
                <div class="col-md-3 text-center text-md-end">
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-dark position-relative border-0 fs-5">
                        <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng
                        @php $cartQty = session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0; @endphp
                        @if($cartQty > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary-custom fs-6">
                                {{ $cartQty }}
                            </span>
                        @endif
                    </a>
                    @auth
                    <div class="dropdown d-inline-block ms-3">
                        <a href="#" class="btn btn-outline-dark border-0 fs-5" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            @if(Auth::user()->role == 1)
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high me-2"></i>Quản trị Admin</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="fa-solid fa-user me-2"></i>Hồ sơ của tôi</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"><i class="fa-solid fa-right-from-bracket me-2"></i>Đăng xuất</a></li>
                        </ul>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="mainNav">
                <ul class="navbar-nav gundam-brand">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('product.index') }}">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('article.index') }}">Tin tức</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Giới thiệu</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Liên hệ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- BANNER (Full width) -->
    @yield('banner')

    <!-- CONTENT -->
    <div class="container my-4">
        @if(session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <!-- FOOTER -->
    <footer class="footer pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h3 class="text-white gundam-brand mb-3">WEB <span class="text-primary-custom">HAKUDA</span></h3>
                    <p>Chuyên cung cấp các dòng mô hình lắp ráp Gundam chính hãng từ Bandai. Cam kết chất lượng, đóng gói siêu cẩn thận và dịch vụ hậu mãi tuyệt vời.</p>
                    <div class="d-flex gap-3 fs-4 mt-3">
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>THÔNG TIN LIÊN HỆ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa-solid fa-location-dot me-2 text-primary-custom"></i> 123 Đường Gunpla, Quận Anime, TP.HCM</li>
                        <li class="mb-2"><i class="fa-solid fa-phone me-2 text-primary-custom"></i> 0123.456.789</li>
                        <li class="mb-2"><i class="fa-solid fa-envelope me-2 text-primary-custom"></i> contact@webhakuda.com</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>CHÍNH SÁCH CHUNG</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#"><i class="fa-solid fa-angle-right me-2 text-primary-custom"></i>Chính sách bảo mật</a></li>
                        <li class="mb-2"><a href="#"><i class="fa-solid fa-angle-right me-2 text-primary-custom"></i>Chính sách đổi trả</a></li>
                        <li class="mb-2"><a href="#"><i class="fa-solid fa-angle-right me-2 text-primary-custom"></i>Hướng dẫn mua hàng</a></li>
                    </ul>
                </div>
            </div>
            <div class="text-center pt-3 border-top border-secondary mt-3 small">
                &copy; 2026 Web Hakuda. All rights reserved. Designed with passion for Gunpla.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
