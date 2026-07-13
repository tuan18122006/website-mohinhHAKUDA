<?php
     require_once './models/BillModel.php';

     class BillController{
        private $billModel;

    public function __construct()
    {
     $this->billModel = new BillModel();
    }

    public function listBills(){
        $listBills = $this->billModel->getAllBills();

        include_once './views/header.php';
        include_once './views/quanlydonhang/list.php';
    }

     public function deleteBill()
    {
        if (isset($_GET['id']) && $_GET['id'] > 0) {
            $id = $_GET['id'];
            $this->billModel->deleteBill($id);
        }
        header('Location: index.php?act=listbill');
        exit();
    }


    public function updateBill(){
        $bill = null;
        if (isset($_GET['id']) && $_GET['id'] > 0){
            $id = $_GET['id'];
            $bill = $this->billModel->getOneBill($id);
        }
        if (isset($_POST['capnhat'])){
            $id = $_POST['id'];
            $trangthai = (int)$_POST['trangthai'];
            $this->billModel->updateBillStatus($id, $trangthai);
            header('Location: index.php?act=listbill');
            exit();
        }

        include_once './views/header.php';
        include_once './views/quanlydonhang/update.php';
    }
        public function myBills(){
        $bills = [];
        if (isset($_SESSION['taikhoan']['id'])){
            $iduser = $_SESSION['taikhoan']['id'];
            $bills = $this->billModel->getBillsByUserId($iduser);
        }
        include_once './clients/header.php';
        include_once './clients/taikhoan/mybill.php';
        include_once './clients/footer.php';
    }
    }
?>