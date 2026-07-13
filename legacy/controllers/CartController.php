<?php
require_once './models/SanPhamModel.php';
require_once './models/BillModel.php';

class CartController{
    private $sanphamModel;
    private $billModel;

    public function __construct()
    {
        $this->sanphamModel = new SanPhamModel();
        $this->billModel = new BillModel();
        if (session_status() === PHP_SESSION_NONE){
            session_start();
        }
    }

    public function addtocart(){
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addtocart'])) {
            $id = $_POST['id'] ?? null;
            $name = $_POST['name'] ?? '';
            $img = $_POST['img'] ?? '';
            $price = $_POST['price'] ?? 0;
            $soluong = 1;

        if ($id) {
            $productExists = false;
            if (isset($_SESSION['mycart'])){
            foreach ($_SESSION['mycart'] as &$item) {
                    if ($item[0] == $id) {
                        $item[4] += $soluong;
                        $item[5] = $item[3] * $item[4];
                        $productExists = true;
                        break;
                    }
                }   
            }
            if (!$productExists) {
                $ttien = $price * $soluong;
                $spadd = [$id, $name, $img, $price, $soluong, $ttien];
                $_SESSION['mycart'][] = $spadd;
            }
        }
        }
        header('Location: index.php?act=viewcart');
        exit();
    }

        public function viewcart()
    {
        include './clients/header.php';
        include './clients/giohang/viewcart.php';
        include './clients/footer.php';
    }

    public function billconfirm()
    {
        if (isset($_POST['dathang'])) {
            $hoten = $_POST['hoten'] ?? '';
            $diachi = $_POST['diachi'] ?? '';
            $email = $_POST['email'] ?? '';
            $sdt = $_POST['sdt'] ?? '';
            $pttt = $_POST['pttt'] ?? 'Thanh toán khi nhận hàng';

            $iduser = isset($_SESSION['taikhoan']['id']) ? $_SESSION['taikhoan']['id'] : null;

            $total = 0;
            if (isset($_SESSION['mycart'])) {
                foreach ($_SESSION['mycart'] as $item) {
                    $total += $item[5];
                }
            }
            $bill_id = $this->billModel->insertBill($hoten, $diachi, $email, $sdt, $pttt, $total, $iduser);
            
            if ($bill_id && isset($_SESSION['mycart'])) {
                foreach ($_SESSION['mycart'] as $item) {
                    $this->billModel->insertCartDetail($bill_id, $item[0], $item[1], $item[2], $item[3], $item[4], $item[5]);
                }
            }
            
            unset($_SESSION['mycart']);
            
            header('Location: index.php?act=billsuccess&id=' . $bill_id);
            exit();
        }
    }

    public function billsuccess(){
        $bill_id = $_GET['id'] ?? null;
        $bill = null;
        $bill_details = [];

        if($bill_id) {
            $bill = $this->billModel-> getBillById($bill_id);
            $bill_details = $this->billModel->getBillDetails($bill_id);
        }

        include './clients/header.php';
        include './clients/giohang/billsuccess.php';
        include './clients/footer.php';

    }
    public function delcart(){
        if (isset($_GET['id']) && ($_GET['id'] > 0 )){
            if (isset($_SESSION['mycart'])){
                $id = (int)$_GET['id'];
                foreach ($_SESSION['mycart'] as $key => $item){
                    if ($item[0] == $id){
                        unset($_SESSION['mycart'][$key]);
                        $_SESSION['mycart'] = array_values($_SESSION['mycart']);
                        break;
                    }
                }
            }
        }
        header('Location: index.php?act=viewcart');
        exit;
    }
    public function bill(){
        include './clients/header.php';
        include './clients/giohang/bill.php';
        include './clients/footer.php';
    }
}
?>