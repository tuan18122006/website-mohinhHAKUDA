<main class="admin-main">
    <div class="admin-content">
        <div class="admin-products">
            <div class="admin-box">
                <div class="admin-boxtitle">CẬP NHẬT TÀI KHOẢN</div>
                <div class="admin-boxcontent">
                    <form action="?act=updatekh" method="post">
                        <div class="admin-row admin-mb10">
                            Mã khách hàng<br>
                            <input type="text" name="id" value="<?= htmlspecialchars($khachhang['id']) ?>" readonly>
                        </div>
                        <div class="admin-row admin-mb10">
                            Tên tài khoản<br>
                            <input type="text" name="user" value="<?= htmlspecialchars($khachhang['user']) ?>">
                        </div>
                        <div class="admin-row admin-mb10">
                            Mật khẩu<br>
                            <input type="password" name="pass" placeholder="Nhập mật khẩu mới ">
                        </div>
                        <div class="admin-row admin-mb10">
                            Email<br>
                            <input type="email" name="email" value="<?= htmlspecialchars($khachhang['email']) ?>">
                        </div>
                        <div class="admin-row admin-mb10">
                            <input type="submit" name="capnhat" value="CẬP NHẬT">
                            <input type="reset" value="NHẬP LẠI">
                            <a href="?act=listkh"><input type="button" value="DANH SÁCH"></a>
                            <?php
                            if (isset($thongbao) && $thongbao != '') {
                                echo "<p style='color:green;'>$thongbao</p>";
                            }
                            ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>