<main class="admin-main">
    <div class="admin-content">
    <div class="admin-products">
    <div class="admin-box">
    <div class="admin-boxtitle">CẬP NHẬT LOẠI HÀNG</div>
    <div class="admin-boxcontent">
        <form action="?act=updatedm&id=<?= $danhmuc['id'] ?>" method="post">
        <div class="admin-row admin-mb10">
        Mã loại<br>
        <input type="text" name="maloai" value="<?= $danhmuc['id'] ?>" readonly>
        </div>
        <div class="admin-row admin-mb10">
            Tên loại<br>
            <input type="text" name="tenloai" value="<?= htmlspecialchars($danhmuc['name']) ?>">
        </div>
        <div class="admin-row admin-mb10">
            <input type="submit" name="capnhat" value="CẬP NHẬT">
            <input type="reset" value="NHẬP LẠI">
            <a href="?act=listdm"><input type="button" value="DANH SÁCH"></a>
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