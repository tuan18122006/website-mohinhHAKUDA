<main>
    <div class="main-layout">
        <div class="boxtrai">
            <div class="box">
                <div class="boxtitle">GIỎ HÀNG</div>
                <div class="boxcontent">
                    <?php if (isset($_SESSION['mycart']) && !empty($_SESSION['mycart'])): ?>
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Hình ảnh</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th>Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $tong = 0;
                                foreach ($_SESSION['mycart'] as $i => $item):
                                    $tong += $item[5];
                                ?>
                                    <tr>
                                        <td><img src="uploads/imgproduct/<?= $item[2] ?>" alt="" width="80"></td>
                                        <td><?= $item[1] ?></td>
                                        <td><?= number_format($item[3], 0, ',', '.') ?> VNĐ</td>
                                        <td><?= $item[4] ?></td>
                                        <td><?= number_format($item[5], 0, ',', '.') ?> VNĐ</td>
                                        <td><a href="index.php?act=delcart&id=<?= $item[0] ?>">Xóa</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" style="text-align: right;"><strong>Tổng tiền:</strong></td>
                                    <td><strong><?= number_format($tong, 0, ',', '.') ?> VNĐ</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="cart-actions">
                            <a href="index.php"><button type="button">Tiếp tục mua hàng</button></a>
                            <a href="index.php?act=bill"><button type="button">Đặt hàng</button></a>
                        </div>
                    <?php else: ?>
                        <p>Giỏ hàng của bạn đang trống.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <aside class="sidebar">
            <?php include './clients/boxright.php' ?>
        </aside>
    </div>
</main>