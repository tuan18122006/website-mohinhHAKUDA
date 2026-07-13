<?php
if(!isset($listsanpham)) $listsanpham = [];
if(!isset($dmsp)) $dmsp = [];
?>
<div class="row mb-5">
    <div class="col-12 mb-4">
        <div id="heroCarousel" class="carousel slide shadow-lg rounded overflow-hidden border border-danger" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="./clients/slider_1.webp" class="d-block w-100" alt="Gundam Hero" style="height: 400px; object-fit: cover; object-position: center;">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-3 border border-danger">
                        <h2 class="gundam-brand text-danger">NEW ARRIVALS</h2>
                        <p>Khám phá bộ sưu tập Gunpla mới nhất với độ chi tiết hoàn hảo.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-dark border-secondary mb-4 shadow">
            <div class="card-header bg-danger text-white fw-bold gundam-brand">
                <i class="fa-solid fa-list me-2"></i> DANH MỤC
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach($dmsp as $dm): ?>
                <li class="list-group-item bg-dark border-secondary">
                    <a href="?act=sanpham&iddm=<?=$dm['id']?>" class="text-light text-decoration-none hover-danger d-block">
                        <i class="fa-solid fa-angle-right me-2 text-danger"></i> <?=$dm['name']?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <?php include "clients/boxright.php" ?>
    </div>

    <div class="col-md-9">
        <h3 class="text-white border-bottom border-danger pb-2 mb-4 gundam-brand">
            SẢN PHẨM <span class="text-danger">NỔI BẬT</span>
        </h3>
        
        <div class="row g-4">
            <?php foreach($listsanpham as $sp): ?>
            <?php 
                $hinh = $sp['img'] ?? '';
                $img_path = $hinh ? "./uploads/imgproduct/".$hinh : "https://via.placeholder.com/300x300?text=No+Image";
                $linksp = "?act=chitietsanpham&id=".$sp['id'];
            ?>
            <div class="col-md-4 col-sm-6">
                <div class="product-card h-100 d-flex flex-column">
                    <a href="<?=$linksp?>" class="product-img-wrapper text-decoration-none">
                        <img src="<?=$img_path?>" alt="<?=$sp['name']?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title text-light fw-bold mb-2">
                            <a href="<?=$linksp?>" class="text-light text-decoration-none hover-danger">
                                <?=$sp['name']?>
                            </a>
                        </h6>
                        <p class="text-danger fw-bold fs-5 mt-auto mb-3">
                            <?=number_format((float)$sp['price'], 0, ',', '.')?> đ
                        </p>
                        <div class="d-flex justify-content-between">
                            <a href="<?=$linksp?>" class="btn btn-outline-danger btn-sm w-100 me-2">Chi tiết</a>
                            <form action="?act=addtocart" method="post" class="w-100">
                                <input type="hidden" name="id" value="<?=$sp['id']?>">
                                <input type="hidden" name="name" value="<?=$sp['name']?>">
                                <input type="hidden" name="img" value="<?=$sp['img']?>">
                                <input type="hidden" name="price" value="<?=$sp['price']?>">
                                <button type="submit" name="addtocart" class="btn btn-danger btn-sm w-100">
                                    <i class="fa-solid fa-cart-plus"></i> Mua
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>