<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-danger fw-bold"><i class="fa-solid fa-box me-2"></i> QUẢN LÝ SẢN PHẨM</h5>
        <a href="index.php?act=addsp" class="btn btn-success btn-sm"><i class="fa-solid fa-plus me-1"></i> Thêm mới</a>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;" class="text-center"><input type="checkbox" id="checkAll" class="form-check-input"></th>
                            <th style="width: 60px;" class="text-center">ID</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th class="text-center">Hình</th>
                            <th>Mô tả</th>
                            <th>Danh mục</th>
                            <th style="width: 100px;" class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($listsanpham)): ?>
                            <?php foreach ($listsanpham as $sp): ?>
                            <tr>
                                <td class="text-center"><input type="checkbox" name="ids[]" value="<?= $sp['id'] ?>" class="form-check-input"></td>
                                <td class="text-center fw-bold text-secondary"><?= $sp['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($sp['name']) ?></td>
                                <td class="text-danger fw-bold"><?= number_format($sp['price'], 0, ',', '.') ?>₫</td>
                                <td class="text-center">
                                    <?php
                                    $imgPath = "uploads/imgproduct/" . $sp['img'];
                                    if (!empty($sp['img']) && file_exists($imgPath)) {
                                        echo "<img src='{$imgPath}' alt='{$sp['name']}' class='rounded shadow-sm' style='max-height: 50px; max-width: 50px; object-fit: contain;'>";
                                    } else {
                                        echo "<span class='badge bg-secondary'>No img</span>";
                                    }
                                    ?>
                                </td>
                                <td><small class="text-muted"><?= htmlspecialchars(mb_strimwidth($sp['mota'], 0, 40, "...")) ?></small></td>
                                <td><span class="badge bg-dark"><?= htmlspecialchars($sp['tendm'] ?? 'Không rõ') ?></span></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="index.php?act=updatesp&id=<?= $sp['id'] ?>" class="btn btn-outline-primary" title="Sửa"><i class="fa-solid fa-pen-to-square"></i></a> 
                                        <a href="index.php?act=deletesp&id=<?= $sp['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')" class="btn btn-outline-danger" title="Xóa"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Chưa có dữ liệu sản phẩm.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <button type="button" class="btn btn-outline-secondary btn-sm me-2"><i class="fa-solid fa-check-double"></i> Chọn tất cả</button>
                <button type="button" class="btn btn-outline-secondary btn-sm me-2"><i class="fa-solid fa-xmark"></i> Bỏ chọn</button>
                <button type="button" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash-can"></i> Xóa các mục đã chọn</button>
            </div>
        </form>
    </div>
</div>