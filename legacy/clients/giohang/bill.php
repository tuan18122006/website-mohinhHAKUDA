<main>
    <div class="main-layout">
        <div class="boxtrai">
            <div class="box">
                <div class="boxtitle">THÔNG TIN ĐẶT HÀNG</div>
                <div class="boxcontent">
                    <form action="index.php?act=billconfirm" method="post" class="bill-form">
                        <?php if(isset($_SESSION['taikhoan'])): ?>
                        <label for="hoten">Họ và Tên:</label>
                        <input type="text" name="hoten" value="<?= htmlspecialchars($_SESSION['taikhoan']['user']) ?>" required><br>

                        <label for="diachi">Địa chỉ:</label>
                        <input type="text" name="diachi"  required><br>

                        <label for="email">Email:</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['taikhoan']['email']) ?>" required><br>

                        <label for="sdt">Số điện thoại:</label>
                        <input type="text" name="sdt"  required><br>
                        <?php else: ?>
                        <label for="hoten">Họ và Tên:</label>
                        <input type="text" name="hoten"  required><br>

                        <label for="diachi">Địa chỉ:</label>
                        <input type="text" name="diachi"  required><br>

                        <label for="email">Email:</label>
                        <input type="email" name="email"  required><br>

                        <label for="sdt">Số điện thoại:</label>
                        <input type="text" name="sdt"  required><br>
                        <?php endif; ?>
                        
                        <label for="pttt">Phương thức thanh toán:</label>
                        <select name="pttt" id="pttt">
                            <option value="Thanh toán khi nhận hàng">Thanh toán khi nhận hàng</option>
                            <option value="Chuyển khoản ngân hàng">Chuyển khoản ngân hàng</option>
                        </select><br>

                        <input type="submit" name="dathang" value="ĐẶT HÀNG">
                    </form>
                </div>
            </div>
        </div>
        <aside class="sidebar">
            <?php include './clients/boxright.php' ?>
        </aside>
    </div>
</main>