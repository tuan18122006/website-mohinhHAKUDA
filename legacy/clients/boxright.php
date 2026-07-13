
<div class="card bg-dark border-secondary mb-4 shadow">
    <div class="card-header bg-danger text-white gundam-brand">
        <i class="fa-solid fa-search me-2"></i> TÌM KIẾM
    </div>
    <div class="card-body">
        <form action="index.php?act=sanpham" method="post">
            <input type="hidden" name="act" value="sanpham">
            <div class="input-group">
                <input type="text" name="kyw" class="form-control bg-dark text-white border-secondary" placeholder="Tên sản phẩm...">
                <button type="submit" class="btn btn-outline-danger"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card bg-dark border-secondary shadow">
    <div class="card-header bg-danger text-white gundam-brand">
        <i class="fa-solid fa-fire me-2"></i> HOT DEALS
    </div>
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            <?php if (isset($top10sp) && !empty($top10sp)): ?>
                <?php foreach ($top10sp as $sp): ?>
                    <li class="list-group-item bg-dark border-secondary d-flex align-items-center">
                        <img src="uploads/imgproduct/<?= htmlspecialchars($sp['img']) ?>" alt="<?= htmlspecialchars($sp['name']) ?>" class="rounded bg-white me-3" style="width: 50px; height: 50px; object-fit: contain;">
                        <a href="index.php?act=chitietsanpham&id=<?= htmlspecialchars($sp['id']) ?>" class="text-light text-decoration-none hover-danger small fw-bold lh-sm">
                            <?= htmlspecialchars($sp['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="list-group-item bg-dark text-secondary text-center small border-0">Chưa có sản phẩm.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
