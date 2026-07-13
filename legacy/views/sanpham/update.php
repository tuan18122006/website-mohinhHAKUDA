<main class="admin-main">
    <div class="admin-content">

        <div class="admin-products">
            <div class="admin-box">
                <div class="admin-boxtitle">CẬP NHẬT SẢN PHẨM</div>
                <div class="admin-boxcontent">
                    <form action="?act=updatesp&id=<?= isset($sanpham['id']) ? $sanpham['id'] : '' ?>" method="post" enctype="multipart/form-data">

                        <div class="admin-row admin-mb10">
                            <label>Danh mục</label>
                            <select name="iddm">
                                <?php foreach($listdanhmuc as $dm): ?>
                                    <option value="<?= $dm['id'] ?>" 
                                        <?= (isset($sanpham['iddm']) && $sanpham['iddm'] == $dm['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dm['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="admin-row admin-mb10">
                            <label>Tên sản phẩm</label>
                            <input type="text" name="tensp"
                                value="<?= isset($sanpham['name']) ? htmlspecialchars($sanpham['name']) : '' ?>" required>
                        </div>

                        <div class="admin-row admin-mb10">
                            <label>Giá</label>
                            <input type="text" name="gia"
                                 value="<?= isset($sanpham['price']) ? htmlspecialchars($sanpham['price']) : '' ?>" required>
                        </div>

                        <div class="admin-row admin-mb10">
                            <label>Hình ảnh hiện tại:</label><br>
                            <?php if (!empty($sanpham['img'])): ?>
                                <img src="./uploads/imgproduct/<?= htmlspecialchars($sanpham['img']) ?>" alt="" width="100">
                            <?php else: ?>
                                Chưa có ảnh
                            <?php endif; ?>
                            <br>
                            <input type="file" name="imgproduct">
                        </div>

                        <div class="admin-row admin-mb10">
                            <label>Mô tả</label><br>
                            <textarea name="mota" rows="5"><?= isset($sanpham['mota']) ? htmlspecialchars($sanpham['mota']) : '' ?></textarea>
                        </div>

                        <div class="admin-row admin-mb10">
                            <input type="submit" name="capnhat" value="CẬP NHẬT">
                            <a href="?act=listsp"><input type="button" value="DANH SÁCH"></a>
                            <?php if (!empty($thongbao)) echo htmlspecialchars($thongbao); ?>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</main>
