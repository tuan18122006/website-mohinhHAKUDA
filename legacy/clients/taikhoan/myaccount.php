<main>
    <div class="main-layout">
        <div class="boxtrai">
            <div class="box">
                <div class="boxtitle">TÀI KHOẢN CỦA TÔI</div>
                <div class="boxcontent formtaikhoan">
                <?php 
                    if (isset($user_info)) {
                    ?>
                    <form action="index.php?act=myaccount" method="post">
                        <div class="row mb10">
                            Tên đăng nhập <br>
                            <input type="text" name="taikhoan" value="<?= htmlspecialchars($user_info['user']) ?>" required>
                        </div>
                        <div class="row mb10">
                            Email <br>
                            <input type="email" name="email" value="<?= htmlspecialchars($user_info['email']) ?>"  required>
                        </div>
                        <div class="row mb10">
                            Mật khẩu <br>
                            <input type="password" name="pass" placeholder="Để trống nếu không muốn thay đổi">
                        </div>
                        <div class="row mb10">
                        <input type="submit" value="Cập nhật" name="capnhat">
                        </div>
                    </form>
                    <?php 
                    if (isset($thongbao) && $thongbao != "") {
                        echo "<p class='thongbao'>".htmlspecialchars($thongbao)."</p>";
                    }
                    ?>
                    <?php } else { ?>
                        <p>Không tìm thấy thông tin tài khoản.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
        <aside class="sidebar">
            <?php include './clients/boxright.php'; ?>
        </aside>
    </div>
</main>