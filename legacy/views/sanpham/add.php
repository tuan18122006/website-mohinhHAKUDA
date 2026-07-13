<main class="admin-main">
    <div class="admin-content">
    <div class="admin-products">
    <div class="admin-box">
    <div class="admin-boxtitle">THÊM MỚI SẢN PHẨM</div>
    <div class="admin-boxcontent">
        <form action="?act=addsp" method="post" enctype="multipart/form-data">
            
            <div class="admin-row admin-mb10">
            <label>Danh mục</label>
            <select name="iddm">
                <?php foreach($listdanhmuc as $dm): ?>
                    <option value="<?= $dm['id'] ?>">
                        <?= $dm['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            </div>

            <div class="admin-row admin-mb10">
            <label>Tên sản phẩm</label>
            <input type="text" name="tensp" required>
            </div>

            <div class="admin-row admin-mb10">
            <label>Giá</label>
            <input type="text" name="gia" required>
            </div>

            <div class="admin-row admin-mb10">
                Hình ảnh<br>
                <input type="file" name="imgproduct">
            </div>

            <div class="admin-row admin-mb10">
                Mô tả<br>
                <textarea name="mota" rows="5"></textarea>
            </div>

            <div class="admin-row admin-mb10">
                <input type="submit" name="themoi" value="THÊM MỚI">
                <input type="reset" value="NHẬP LẠI">
                <a href="?act=listsp"><input type="button" value="DANH SÁCH"></a>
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
