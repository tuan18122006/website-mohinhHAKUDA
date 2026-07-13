<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GUNDAM SHOP - Premium Mecha Store</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Orbitron:wght@700&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Custom Style -->
  <link rel="stylesheet" href="./clients/style.css">
</head>
<body class="bg-dark text-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-black sticky-top shadow border-bottom border-danger">
  <div class="container">
    <a class="navbar-brand gundam-brand" href="?act=/">
      <i class="fa-solid fa-robot text-danger me-2"></i>GUNDAM<span class="text-danger">SHOP</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 text-uppercase fw-bold">
        <li class="nav-item"><a class="nav-link" href="?act=/">Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Sản phẩm</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Giới thiệu</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Liên hệ</a></li>
      </ul>
      <div class="d-flex align-items-center">
        <?php $link_tk = isset($_SESSION['taikhoan']) ? '?act=myaccount' : '?act=dangnhap'; ?>
        <a href="<?= $link_tk ?>" class="btn btn-outline-light btn-sm me-2"><i class="fa-solid fa-user"></i> Tài khoản</a>
        <a href="?act=viewcart" class="btn btn-danger btn-sm"><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng</a>
      </div>
    </div>
  </div>
</nav>

<div class="container my-5 main-wrapper">
