<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-danger fw-bold"><i class="fa-solid fa-list me-2"></i> QUẢN LÝ DANH MỤC</h5>
        <a href="index.php?act=adddm" class="btn btn-success btn-sm"><i class="fa-solid fa-plus me-1"></i> Thêm mới</a>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;" class="text-center"><input type="checkbox" id="checkAll" class="form-check-input"></th>
                            <th style="width: 80px;" class="text-center">ID</th>
                            <th>Tên danh mục</th>
                            <th style="width: 150px;" class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($listdanhmuc)): ?>
                            <?php foreach ($listdanhmuc as $dm): ?>
                            <tr>
                                <td class="text-center"><input type="checkbox" name="ids[]" value="<?= $dm['id'] ?>" class="form-check-input"></td>
                                <td class="text-center fw-bold text-secondary"><?= $dm['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($dm['name']) ?></td>
                                <td class="text-center">
                                    <a href="index.php?act=updatedm&id=<?= $dm['id'] ?>" class="btn btn-primary btn-sm" title="Sửa"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="index.php?act=deletedm&id=<?= $dm['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')" class="btn btn-danger btn-sm" title="Xóa"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Chưa có dữ liệu danh mục.</td>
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