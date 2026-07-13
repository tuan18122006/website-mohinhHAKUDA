<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ADMIN - GUNDAM SHOP</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Orbitron:wght@700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="./views/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand gundam-brand" href="?act=/">
      <i class="fa-solid fa-robot me-2"></i>GUNDAM<span class="text-dark">ADMIN</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-bold">
        <li class="nav-item"><a class="nav-link text-white" href="?act=adddm"><i class="fa-solid fa-list me-1"></i> Danh mục</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="?act=addsp"><i class="fa-solid fa-box me-1"></i> Sản phẩm</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="?act=listkh"><i class="fa-solid fa-users me-1"></i> Khách hàng</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="?act=listbill"><i class="fa-solid fa-file-invoice-dollar me-1"></i> Đơn hàng</a></li>
        <li class="nav-item ms-lg-3"><a class="nav-link text-warning" href="index.php"><i class="fa-solid fa-store me-1"></i> Xem cửa hàng</a></li>
      </ul>
      <span class="navbar-text text-white">
        Xin chào, Admin!
      </span>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5" style="min-height: 70vh;">
