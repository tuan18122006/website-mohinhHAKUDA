<main>
    <div class="main-layout">
        <div class="boxtrai">
            <div class="box">
                <div class="boxtitle">ĐƠN HÀNG CỦA TÔI</div>
                <div class="boxcontent">
                    <?php if (isset($bills) && !empty($bills)): ?>
                        <?php
                        $status_options = [
                            0 => 'Đang xử lý',
                            1 => 'Đang giao hàng',
                            2 => 'Đã giao hàng',
                            3 => 'Đã hủy',
                        ];
                        ?>
                    <table class="cart-table">  
                    <thead>
                        <tr>
                            <th>Mã đơn hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bills as $bill): ?>
                            <tr>
                                <td><?= htmlspecialchars($bill['id']) ?></td>
                                <td><?= htmlspecialchars($bill['ngaydathang']) ?></td>
                                <td><?= htmlspecialchars($bill['total']) ?> VNĐ</td>
                                <td>
                                    <?= htmlspecialchars(($status_options[$bill['trangthai']] ?? 'không xác định')) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    </table>
                    <?php else: ?>
                        <p>Bạn chưa có hóa đơn nào. </p>
                    <?php endif; ?>    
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