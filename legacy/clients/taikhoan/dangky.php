<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5 mb-5 mt-4">
        <div class="card bg-dark border-secondary shadow-lg">
            <div class="card-header bg-danger text-white gundam-brand text-center py-3">
                <h5 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i> ĐĂNG KÝ THÀNH VIÊN</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($loi) && $loi != ""): ?>
                    <div class="alert alert-danger py-2 text-center border-danger">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> <?= htmlspecialchars($loi) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($thongbao) && $thongbao != ""): ?>
                    <div class="alert alert-success py-2 text-center border-success">
                        <i class="fa-solid fa-circle-check me-1"></i> <?= htmlspecialchars($thongbao) ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?act=dangky" method="post">
                    <div class="mb-3">
                        <label class="form-label text-light fw-bold">Tên đăng nhập</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary text-white border-secondary"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="taikhoan" class="form-control bg-dark text-white border-secondary" placeholder="Nhập tên đăng nhập..." required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light fw-bold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary text-white border-secondary"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" placeholder="Nhập địa chỉ email..." required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-light fw-bold">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary text-white border-secondary"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="pass" class="form-control bg-dark text-white border-secondary" placeholder="Nhập mật khẩu..." required>
                        </div>
                    </div>
                    <button type="submit" name="dangky" class="btn btn-danger w-100 py-2 fw-bold text-uppercase shadow-sm">Đăng ký ngay</button>
                </form>
            </div>
            <div class="card-footer bg-black border-secondary text-center py-3">
                <span class="text-secondary">Đã có tài khoản?</span>
                <a href="index.php?act=dangnhap" class="text-danger text-decoration-none fw-bold ms-2"><i class="fa-solid fa-arrow-right-to-bracket me-1"></i>Đăng nhập</a>
            </div>
        </div>
    </div>
</div>