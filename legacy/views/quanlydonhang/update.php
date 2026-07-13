<main class="admin-main">
    <div class="admin-content">
        <div class="admin-box">
            <div class="admin-boxtitle">CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG</div>
            <div class="admin-boxcontent">
                <?php if ($bill): ?>
                    <form action="index.php?act=updatebill" method="post">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($bill['id']) ?>">
                        
                        <div class="admin-row admin-mb10">
                            Họ tên:<br>
                            <input type="text" id="hoten" value="<?= htmlspecialchars($bill['hoten']) ?>" disabled>
                        </div>

                        <div class="admin-row admin-mb10">
                            Tổng tiền:<br>
                            <input type="text" id="total" value="<?= number_format($bill['total']) ?> VNĐ" disabled>
                        </div>
                        
                        <div class="admin-row admin-mb10">
                        Tình trạng đơn hàng:<br>
                        <select name="trangthai" id="trangthai">
                            <option value="0" <?= ($bill['trangthai'] == 0) ? 'selected' : '' ?>>Đang xử lý</option>
                            <option value="1" <?= ($bill['trangthai'] == 1) ? 'selected' : '' ?>>Đang giao hàng</option>
                            <option value="2" <?= ($bill['trangthai'] == 2) ? 'selected' : '' ?>>Đã giao hàng</option>
                            <option value="3" <?= ($bill['trangthai'] == 3) ? 'selected' : '' ?>>Đã hủy</option>
                        </select>
                        </div>

                        <div class="admin-row admin-mb10">
                            <input type="submit" name="capnhat" value="CẬP NHẬT">
                            <input type="reset" value="NHẬP LẠI">
                            <a href="index.php?act=listbill"><input type="button" value="DANH SÁCH"></a>
                        </div>
                        <?php
                            if (isset($thongbao) && $thongbao != '') {
                                echo "<p style='color:green;'>$thongbao</p>";
                            }
                        ?>
                    </form>
                <?php else: ?>
                    <p>Không tìm thấy đơn hàng để cập nhật.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>