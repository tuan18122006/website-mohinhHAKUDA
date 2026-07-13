<?php
require_once './models/UserModel.php';
require_once './models/SanPhamModel.php';
require_once './models/DanhMucModel.php';

class UserController{
    private $model;
    private $spModel;
    private $dmModel;

    public function __construct()
    {
        $this->model = new UserModel();
        $this->spModel = new SanPhamModel();
        $this->dmModel = new DanhMucModel();
    }
    public function dangky(){
        $thongbao = "";
        $loi = "";
        if (isset($_POST['dangky'])){
            $user = trim($_POST['taikhoan']);
            $pass = trim($_POST['pass']);
            $email = trim($_POST['email']);

            try {
                $this->model->insertUser($user, $pass, $email);
                $thongbao = "Đăng ký thành công! Vui lòng đăng nhập";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $loi = "Tên đăng nhập (hoặc Email) đã tồn tại. Vui lòng chọn tên khác!";
                } else {
                    $loi = "Có lỗi xảy ra, vui lòng thử lại sau.";
                }
            }
        }
        $dmsp = $this->dmModel->getAllDanhmuc();
        $top10sp = $this->spModel->getTop10();
        include_once './clients/header.php';
        include_once './clients/taikhoan/dangky.php';
        include_once './clients/footer.php';
    }
    public function dangnhap(){
        if (isset($_POST['taikhoan'])){
        $user = trim($_POST['taikhoan']);
        $pass = trim($_POST['pass']);

        $checkuser = $this->model->checkUser($user,$pass);

        if (is_array($checkuser)){
            $_SESSION['taikhoan'] = $checkuser;
            header('Location: index.php ');
            exit;
        }else{
            $_SESSION['thongbao_login'] = "Tài khoản hoặc mật khẩu không chính xác.";
        }
        }
        $dmsp = $this->dmModel->getAllDanhmuc();
        $top10sp = $this->spModel->getTop10();
        include_once './clients/header.php';
        include_once './clients/taikhoan/dangnhap.php';
        include_once './clients/footer.php';
    }
    public function myAccount(){
        if (!isset($_SESSION['taikhoan'])){
            header('Location: index.php?act=dangnhap');
            exit;
        }
        $thongbao = "";
        $user_id = $_SESSION['taikhoan']['id'];

        $user_info = $this->model->getOne($user_id);
        if (isset($_POST['capnhat'])){
            $user_name = trim($_POST['taikhoan']);
            $email = trim($_POST['email']);
            $pass = trim($_POST['pass']);

            if (!empty($user_name) && !empty($email)){
                $this->model->updateUser($user_id, $user_name, $pass, $email);
                $thongbao = "Cập Nhật tài khoản thành công";

                $_SESSION['taikhoan'] = $this->model->getOne(($user_id));
                $user_info = $_SESSION['taikhoan'];
            }else{
                $thongbao = "Tên đăng nhập và Email không được để trống";
            }
        }
        $dmsp = $this->dmModel->getAllDanhmuc();
        $top10sp = $this->spModel->getTop10();
        include_once './clients/header.php';
        include_once './clients/taikhoan/myaccount.php';
        include_once './clients/footer.php';
    }
    public function dangxuat(){
        session_destroy();
        unset($_SESSION['taikhoan']);
        header('Location: index.php');
        exit;
    }
    public function quenmk(){
        $thongbao = "";
        if (isset($_POST['guiemail'])){
            $email = trim($_POST['email']);
            $checkemail = $this->model->checkEmail($email);
            if ($checkemail){
                $thongbao = "Vui lòng kiểm tra email để đặt lại mật khẩu";
            }else{
                $thongbao = "Email này không tồn tại trong hệ thống";
            }
        }
        $dmsp = $this->dmModel->getAllDanhmuc();
        $top10sp = $this->spModel->getTop10();
        include_once './clients/header.php';
        include_once './clients/taikhoan/quenmk.php';
        include_once './clients/footer.php';
    }
    public function listKhachHang(){
        $listkhachhang = $this->model->getAllUsers();
        include_once './views/header.php';
        include_once './views/taikhoan/listkh.php';
    }

    public function addKhachHang(){
        if(isset($_POST['themoi'])){
            $user = trim($_POST['user']);
            $pass = trim($_POST['pass']);
            $email = trim($_POST['email']);

            $this->model->insertUser($user, $pass, $email);
            $thongbao = "Thêm tài khoản thành công!";
        }
        include_once './views/header.php';
        include_once './views/taikhoan/addkh.php';
    }

    public function deleteKhachHang(){
        if (isset($_GET['id']) && $_GET['id'] > 0){
            $this->model->deleteUser($_GET['id']);
        }
        header('Location: index.php?act=listkh');
        exit;
    }
    public function updateKhachHang(){
        $thongbao = "";
        $khachhang = null;
        if (isset($_GET['id']) && $_GET['id'] > 0){
            $khachhang = $this->model->getOne($_GET['id']);
        }
        if (isset($_POST['capnhat'])){
            $id = trim($_POST['id']);
            $user = trim($_POST['user']);
            $pass = trim($_POST['pass']);
            $email = trim($_POST['email']);

            $this->model->updateUser($id, $user, $pass, $email);
            $khachhang = $this->model->getOne($id);
            $thongbao = " Cập nhật tài khoản thành công!";
        }
        include_once './views/header.php';
        include_once './views/taikhoan/updatekh.php';
    }
}
?>