
                <div class="admin-boxtitle">DANH SÁCH TÀI KHOẢN</div>
                <div class="admin-boxcontent">
                    <form action="index.php?act=delete_multi_kh" method="post" onsubmit="return confirm('Bạn có chắc muốn xóa các mục đã chọn không?')">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="checkAll"></th>
                                    <th>ID</th>
                                    <th>Tên tài khoản</th>
                                    <th>Mật khẩu</th>
                                    <th>Email</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($listkhachhang as $kh): ?>
                                    <tr>
                                        <td><input type="checkbox" name="ids[]" value="<?= $kh['id'] ?>"></td>
                                        <td><?= $kh['id'] ?></td>
                                        <td><?= htmlspecialchars($kh['user']) ?></td>
                                        <td><?= htmlspecialchars($kh['pass']) ?></td>
                                        <td><?= htmlspecialchars($kh['email']) ?></td>
                                        <td>
                                            <a href="index.php?act=updatekh&id=<?= $kh['id'] ?>" class="btn-update">Sửa</a> |
                                            <a href="index.php?act=deletekh&id=<?= $kh['id'] ?>" onclick="return confirm('Xóa tài khoản này?')" class="btn-delete">Xóa</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="admin-actions">
                            <a href="index.php?act=addkh"><button type="button">Nhập thêm</button></a>
                        </div>
                    </form>
                </div>
