<div class="row2">
    <div class="row2 font-bold">
        <div class="admin-boxtitle">DANH SÁCH ĐƠN HÀNG</div>
    </div>
    <div class="row2 form-content">
        <form action="index.php?act=delete_multi_bill" method="post" onsubmit="return confirm('Bạn có chắc muốn xóa các đơn hàng đã chọn không?')">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="checkAll"></th>
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Tình trạng</th>
                        <th>Ngày đặt hàng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($listBills) && !empty($listBills)): ?>
                        <?php foreach ($listBills as $bill): ?>
                            <tr>
                                <td><input type="checkbox" name="ids[]" value="<?= htmlspecialchars($bill['id']) ?>"></td>
                                <td><?= htmlspecialchars($bill['id']) ?></td>
                                <td><?= htmlspecialchars($bill['hoten']) ?></td>
                                <td><?= number_format($bill['total']) ?> VNĐ</td>
                                <td>
                                <?php
                                $status_options = [
                                    0 => 'Đang xử lý',
                                    1 => 'Đang giao hàng',
                                    2 => 'Đã giao hàng',
                                    3 => 'Đã hủy'
                                ];
                                echo htmlspecialchars($status_options[$bill['trangthai']] ?? 'Không xác định');
                                ?>
                                </td>
                                <td><?= htmlspecialchars($bill['ngaydathang']) ?></td>
                                <td>
                                    <a href="index.php?act=updatebill&id=<?= htmlspecialchars($bill['id'])  ?>" class="btn-update">Sửa</a> |
                                    <a href="index.php?act=deletebill&id=<?= htmlspecialchars($bill['id']) ?>" onclick="return confirm('Xóa đơn hàng này?')" class="btn-delete">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">Không có đơn hàng nào.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </form>
    </div>
</div>