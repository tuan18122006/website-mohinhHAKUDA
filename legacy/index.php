<?php
session_start(); 
ob_start();

require_once './commons/env.php';
require_once './commons/function.php';

require_once './controllers/ClientController.php';
require_once './controllers/DanhMucController.php';
require_once './controllers/ProductController.php';
require_once './controllers/SanphamController.php';
require_once './controllers/UserController.php';
require_once './controllers/CartController.php';
require_once './controllers/BillController.php';

require_once './models/DanhMucModel.php';
require_once './models/SanPhamModel.php';
require_once './models/UserModel.php';
require_once './models/BillModel.php';

$act = $_GET['act'] ?? '/';

match ($act) {
    '/'                 => (new ProductController())->home(),

    'adddm'             => (new DanhMucController())->addDanhMuc(),
    'listdm'            => (new DanhMucController())->listDanhMuc(),
    'deletedm'          => (new DanhMucController())->delete(),
    'updatedm'          => (new DanhMucController())->updateDanhMuc(),

    'addsp'             => (new SanPhamController())->addSanPham(),
    'listsp'            => (new SanPhamController())->listSanPham(),
    'deletesp'          => (new SanPhamController())->delete(),
    'updatesp'          => (new SanPhamController())->updateSanPham(),

    'admin'             => (new ProductController())->admin(),

    'chitiet'           =>(new ClientController())->Chitiet(),  
    'gioithieu'           =>(new ClientController())->gioiThieu(),  
    'lienhe'           =>(new ClientController())->lienHe(),  
    'gopy'           =>(new ClientController())->gopY(),  
    'hoidap'           =>(new ClientController())->hoiDap(),  

    'dangky'           =>(new UserController())->dangky(),
    'dangnhap'           =>(new UserController())->dangnhap(),
    'dangxuat'           =>(new UserController())->dangxuat(),
    'quenmk'           =>(new UserController())->quenmk(),
    'myaccount'           =>(new UserController())->myAccount(),

    "sanpham"             =>(new ProductController())->listByDm(),
    'chitietsanpham'      =>(new ProductController())->detail(), 

    'listkh'           =>(new UserController())->listKhachHang(),
    'addkh'           =>(new UserController())->addKhachHang(),
    'deletekh'           =>(new UserController())->deleteKhachHang(),
    'updatekh'           =>(new UserController())->updateKhachHang(),

    'addtocart'           =>(new CartController())->addtocart(),
    'viewcart'           =>(new CartController())->viewcart(),
    'delcart'           =>(new CartController())->delcart(),
    'bill'           =>(new CartController())->bill(),
    'billconfirm'           =>(new CartController())->billconfirm(),
    'billsuccess'           =>(new CartController())->billsuccess(),

    'listbill'           =>(new BillController())->listBills(),
    'deletebill'           =>(new BillController())->deleteBill(),
    'updatebill'           =>(new BillController())->updateBill(),
    'mybill'           =>(new BillController())->myBills(),
    

    default => (new ProductController())->home(),
    };

ob_end_flush(); 