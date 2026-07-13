<main class="admin-main">
    <div class="admin-content">
    <div class="admin-products">
    <div class="admin-box">
    <div class="admin-boxtitle">THÊM MỚI LOẠI HÀNG</div>
    <div class="admin-boxcontent">
        <form action="?act=adddm" method="post">
        <div class="admin-row admin-mb10">
            Mã loại<br>
            <input type="text" name="maloai" >
        </div>
        <div class="admin-row admin-mb10">
            Tên loại<br>
            <input type="text" name="tenloai">
        </div>
        <div class="admin-row admin-mb10">
            <input type="submit" name="themoi" value="THÊM MỚI">
            <input type="reset" value="NHẬP LẠI">
            <a href="?act=listdm"><input type="button" value="DANH SÁCH"></a>
            <?php
            if(isset($thongbao)&&($thongbao!='')) echo $thongbao;
            ?>
            </div>
            </form>
            </div>
          </div>
        </div>

      </div>
    </main>
