<div class="row">
    <!-- Sidebar bên trái -->
    <div class="col-md-3 mb-4">
        <div class="card bg-dark border-secondary mb-4 shadow">
            <div class="card-header bg-danger text-white fw-bold gundam-brand">
                <i class="fa-solid fa-list me-2"></i> DANH MỤC
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach($dmsp ?? [] as $dm): ?>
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

    <!-- Cột chính -->
    <div class="col-md-9">
        <h3 class="text-white border-bottom border-danger pb-2 mb-4 gundam-brand text-uppercase">
            <?php if(isset($kyw) && $kyw != ""): ?>
                KẾT QUẢ TÌM KIẾM: <span class="text-danger"><?= htmlspecialchars($kyw) ?></span>
            <?php else: ?>
                DANH MỤC: <span class="text-danger"><?= htmlspecialchars($tendm ?? 'TẤT CẢ') ?></span>
            <?php endif; ?>
        </h3>
        
        <div class="row g-4">
            <?php if (!empty($listsanpham)): ?>
                <?php foreach ($listsanpham as $sanpham): ?>
                    <?php 
                        $img_path = !empty($sanpham['img']) ? "uploads/imgproduct/".htmlspecialchars($sanpham['img']) : "https://via.placeholder.com/300"; 
                        $linksp = "index.php?act=chitietsanpham&id=".$sanpham['id'];
                    ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="product-card h-100 d-flex flex-column shadow">
                            <a href="<?=$linksp?>" class="product-img-wrapper text-decoration-none">
                                <img src="<?=$img_path?>" alt="<?=htmlspecialchars($sanpham['name'])?>">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title text-light fw-bold mb-2">
                                    <a href="<?=$linksp?>" class="text-light text-decoration-none hover-danger">
                                        <?=htmlspecialchars($sanpham['name'])?>
                                    </a>
                                </h6>
                                <p class="text-danger fw-bold fs-5 mt-auto mb-3">
                                    <?=number_format((float)$sanpham['price'], 0, ',', '.')?> đ
                                </p>
                                <div class="d-flex justify-content-between">
                                    <a href="<?=$linksp?>" class="btn btn-outline-danger btn-sm w-100 me-2">Chi tiết</a>
                                    <form action="index.php?act=addtocart" method="post" class="w-100">
                                        <input type="hidden" name="id" value="<?=$sanpham['id']?>">
                                        <input type="hidden" name="name" value="<?=htmlspecialchars($sanpham['name'])?>">
                                        <input type="hidden" name="img" value="<?=htmlspecialchars($sanpham['img'])?>">
                                        <input type="hidden" name="price" value="<?=$sanpham['price']?>">
                                        <button type="submit" name="addtocart" class="btn btn-danger btn-sm w-100">
                                            <i class="fa-solid fa-cart-plus"></i> Mua
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-dark border-secondary text-center text-secondary">
                        <i class="fa-solid fa-box-open mb-3 fs-1"></i><br>
                        Chưa có sản phẩm nào.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
