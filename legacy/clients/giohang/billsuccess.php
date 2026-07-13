<main>
    <div class="main-layout">
        <div class="boxtrai">
            <div class="box">
                <div class="boxtitle">ĐẶT HÀNG THÀNH CÔNG</div>
                <div class="boxcontent bill-success-content">
                    <h3>Cảm ơn quý khách đã đặt hàng!</h3>
                    <?php if ($bill): ?>
                        <p><strong>Mã đơn hàng:</strong> <?= $bill['id'] ?></p>
                        <p><strong>Ngày đặt hàng:</strong> <?= $bill['ngaydathang'] ?></p>
                        <p><strong>Tổng tiền:</strong> <?= number_format($bill['total'], 0, ',', '.') ?> VNĐ</p>

                        <h4>Thông tin khách hàng:</h4>
                        <p><strong>Họ tên:</strong> <?= htmlspecialchars($bill['hoten']) ?></p>
                        <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($bill['diachi']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($bill['email']) ?></p>
                        <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($bill['sdt']) ?></p>

                        <h4>Chi tiết đơn hàng:</h4>
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Hình ảnh</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bill_details as $item): ?>
                                    <tr>
                                        <td><img src="uploads/imgproduct/<?= $item['img'] ?>" alt="" width="80"></td>
                                        <td><?= $item['tensp'] ?></td>
                                        <td><?= number_format($item['gia'], 0, ',', '.') ?> VNĐ</td>
                                        <td><?= number_format($item['soluong'], 0, ',', '.') ?></td>
                                        <td><?= number_format($item['thanhtien'], 0, ',', '.') ?> VNĐ</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>Không tìm thấy thông tin đơn hàng.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <aside class="sidebar">
            <?php include './clients/boxright.php' ?>
        </aside>
    </div>
</main>