<main>
    <div class="main-layout">
        <div class="boxtrai">
            <div class="box">
                <div class="boxtitle">QUÊN MẬT KHẨU</div>
                <div class="boxcontent formtaikhoan">
                <form action="index.php?act=quenmk" method="post">
                    <div class="row mb10">
                        Email <br>
                        <input type="email" name="email" require>
                    </div>
                    <div class="row mb10">
                    <input type="submit" value="Gửi" name="guiemail">
                    </div>
                </form>

                <?php
                if (isset($thongbao) && $thongbao != "") {
                    echo "<p style='color: red; font-weight: bold; text-align: center; margin-top: 10px;'>".htmlspecialchars($thongbao)."</p>";
                }
                ?>
                </div>
            </div>
        </div>
        <aside class="sidebar">
            <?php 
            include './clients/boxright.php'; 
            ?>
        </aside>
    </div>
</main>