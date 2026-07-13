<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5 mb-5 mt-4">
        <div class="card bg-dark border-secondary shadow-lg">
            <div class="card-header bg-danger text-white gundam-brand text-center py-3">
                <h5 class="mb-0"><i class="fa-solid fa-user-shield me-2"></i> ĐĂNG NHẬP HỆ THỐNG</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($_SESSION['thongbao_login']) && $_SESSION['thongbao_login'] != ""): ?>
                    <div class="alert alert-danger py-2 text-center border-danger">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> <?= htmlspecialchars($_SESSION['thongbao_login']) ?>
                    </div>
                    <?php unset($_SESSION['thongbao_login']); ?>
                <?php endif; ?>

                <?php if (isset($thongbao) && $thongbao != ""): ?>
                    <div class="alert alert-success py-2 text-center border-success">
                        <i class="fa-solid fa-circle-check me-1"></i> <?= htmlspecialchars($thongbao) ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?act=dangnhap" method="post">
                    <div class="mb-3">
                        <label class="form-label text-light fw-bold">Tên đăng nhập</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary text-white border-secondary"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="taikhoan" class="form-control bg-dark text-white border-secondary" placeholder="Nhập tên đăng nhập..." required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light fw-bold">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary text-white border-secondary"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="pass" class="form-control bg-dark text-white border-secondary" placeholder="Nhập mật khẩu..." required>
                        </div>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="ghinho" class="form-check-input bg-dark border-secondary" id="rememberMe">
                        <label class="form-check-label text-secondary" for="rememberMe">Ghi nhớ đăng nhập</label>
                    </div>
                    <button type="submit" name="dangnhap" class="btn btn-danger w-100 py-2 fw-bold text-uppercase shadow-sm">Đăng nhập ngay</button>
                </form>
            </div>
            <div class="card-footer bg-black border-secondary text-center py-3">
                <a href="index.php?act=quenmk" class="text-secondary text-decoration-none hover-danger me-3"><i class="fa-solid fa-key me-1"></i>Quên mật khẩu?</a>
                <span class="text-secondary">|</span>
                <a href="index.php?act=dangky" class="text-danger text-decoration-none fw-bold ms-3"><i class="fa-solid fa-user-plus me-1"></i>Đăng ký mới</a>
            </div>
        </div>
    </div>
</div>
