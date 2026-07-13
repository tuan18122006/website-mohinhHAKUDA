<main class="admin-main">
    <div class="admin-content">
        <div class="admin-products">
            <div class="admin-box">
                <div class="admin-boxtitle">THÊM MỚI TÀI KHOẢN</div>
                <div class="admin-boxcontent">
                    <form action="?act=addkh" method="post">
                        <div class="admin-row admin-mb10">
                            ID<br>
                            <input type="text" name="id">
                        </div>
                        <div class="admin-row admin-mb10">
                            Tên tài khoản<br>
                            <input type="text" name="user">
                        </div>
                        <div class="admin-row admin-mb10">
                            Mật khẩu<br>
                            <input type="password" name="pass">
                        </div>
                        <div class="admin-row admin-mb10">
                            Email<br>
                            <input type="email" name="email">
                        </div>
                        <div class="admin-row admin-mb10">
                            <input type="submit" name="themoi" value="THÊM MỚI">
                            <input type="reset" value="NHẬP LẠI">
                            <a href="?act=listkh"><input type="button" value="DANH SÁCH"></a>
                            <?php
                            if (isset($thongbao) && ($thongbao != '')) echo $thongbao;
                            ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>