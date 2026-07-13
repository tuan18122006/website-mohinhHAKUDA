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
        <div class="card bg-dark border-secondary mb-4 shadow">
            <div class="card-header bg-danger text-white gundam-brand">
                <i class="fa-solid fa-info-circle me-2"></i> CHI TIẾT SẢN PHẨM
            </div>
            <div class="card-body">
                <?php if (!empty($sanpham)): ?>
                    <div class="row">
                        <div class="col-md-5">
                            <div class="product-img-wrapper rounded border border-secondary mb-3">
                                <?php $img_path = !empty($sanpham['img']) ? "uploads/imgproduct/".htmlspecialchars($sanpham['img']) : "https://via.placeholder.com/300"; ?>
                                <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($sanpham['name']) ?>" class="img-fluid w-100">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <h2 class="text-white gundam-brand mb-3"><?= htmlspecialchars($sanpham['name']) ?></h2>
                            <p class="text-danger fw-bold fs-3 mb-4"><?= number_format($sanpham['price'], 0, ',', '.') ?> VNĐ</p>
                            
                            <div class="mb-4 text-light">
                                <strong><i class="fa-solid fa-align-left me-2"></i> Mô tả:</strong><br>
                                <?= nl2br(htmlspecialchars($sanpham['mota'] ?? 'Chưa có mô tả')) ?>
                            </div>
                            
                            <form action="index.php?act=addtocart" method="post" class="d-flex align-items-center gap-3 mt-4">
                                <input type="hidden" name="id" value="<?= $sanpham['id'] ?>">
                                <input type="hidden" name="name" value="<?= htmlspecialchars($sanpham['name']) ?>">
                                <input type="hidden" name="img" value="<?= htmlspecialchars($sanpham['img']) ?>">
                                <input type="hidden" name="price" value="<?= $sanpham['price'] ?>">
                                
                                <div class="input-group" style="width: 130px;">
                                    <span class="input-group-text bg-secondary text-white border-secondary">SL</span>
                                    <input type="number" name="soluong" value="1" min="1" class="form-control bg-dark text-white border-secondary text-center">
                                </div>
                                <button type="submit" name="addtocart" class="btn btn-danger btn-lg px-4 flex-grow-1">
                                    <i class="fa-solid fa-cart-plus me-2"></i> MUA NGAY
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">Sản phẩm không tồn tại hoặc đã bị xóa.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sản phẩm liên quan -->
        <h4 class="text-white border-bottom border-danger pb-2 mb-4 gundam-brand mt-5">
            SẢN PHẨM <span class="text-danger">CÙNG LOẠI</span>
        </h4>
        <div class="row g-3">
            <?php if (!empty($splienquan)): ?>
                <?php foreach ($splienquan as $sp): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="product-card h-100 d-flex flex-column shadow">
                            <?php $img_path = !empty($sp['img']) ? "uploads/imgproduct/".htmlspecialchars($sp['img']) : "https://via.placeholder.com/300"; ?>
                            <a href="index.php?act=chitietsanpham&id=<?= $sp['id'] ?>" class="product-img-wrapper text-decoration-none" style="height: 180px;">
                                <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($sp['name']) ?>">
                            </a>
                            <div class="card-body p-3 d-flex flex-column">
                                <h6 class="card-title text-light fw-bold mb-2 fs-6">
                                    <a href="index.php?act=chitietsanpham&id=<?= $sp['id'] ?>" class="text-light text-decoration-none hover-danger">
                                        <?= htmlspecialchars($sp['name']) ?>
                                    </a>
                                </h6>
                                <p class="text-danger fw-bold mt-auto mb-0">
                                    <?= number_format($sp['price']) ?> VNĐ
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12"><p class="text-secondary">Không có sản phẩm cùng loại.</p></div>
            <?php endif; ?>
        </div>
    </div>
</div>