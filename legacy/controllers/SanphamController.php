<?php
require_once './models/SanPhamModel.php';
require_once './models/DanhMucModel.php';

class SanphamController{
    private $model;
    private $danhmucModel;

    public function __construct()
    {
        $this->model = new SanPhamModel();
        $this->danhmucModel = new DanhMucModel();
    }

    public function listSanPham()
    {
        $listsanpham = $this->model->getAll();
        include_once './views/header.php';
        include 'views/sanpham/list.php';
    }
    public function addSanPham(){
            $thongbao = "";
            $listdanhmuc = $this->danhmucModel->getAll();
        if(isset($_POST['themoi'])){
                $tensp = trim($_POST['tensp']);
                $gia = trim($_POST['gia']);
                $mota = trim($_POST['mota']);
                $iddm = $_POST['iddm'] ?? '';

                $hinh = "";
            if(isset($_FILES['imgproduct']) && $_FILES['imgproduct']['error'] == 0){
                    $hinh = time() . '_' . basename($_FILES['imgproduct']['name']);
                    $target_dir = "./uploads/imgproduct/";
                    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
                    if (!move_uploaded_file($_FILES["imgproduct"]["tmp_name"], $target_dir . $hinh)) {
                        $thongbao = " Lỗi upload ảnh!";
                    }
                }
                    if (!empty($tensp) && !empty($gia) && !empty($iddm)) {
                    $this->model->insert($tensp, $gia, $hinh, $mota, $iddm);
                    $thongbao = " Thêm sản phẩm thành công!";
                }else{
                    $thongbao = "vui lòng nhập dầy đủ thông tin";
            }
        }
            include_once './views/header.php';
            include_once './views/sanpham/add.php';
    }
    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
        }
        header('Location: index.php?act=listsp');
        exit;
    }
    
    public function delete_multi()
    {
        if (isset($_POST['ids'])) {
            foreach ($_POST['ids'] as $id) {
                $this->model->delete($id);
            }
        }
        header('Location: index.php?act=listsp');
        exit;
    }
    
    public function updateSanPham(){
    $thongbao = "";
    $listdanhmuc = $this->danhmucModel->getAll();
        
    if (isset($_GET['id'])){
        $id = $_GET['id'];
        $sanpham = $this->model->getOne($id);

        if (!$sanpham){
            $thongbao = "không tìm thấy sản phẩm";
            include_once './views/header.php';
            include './views/sanpham/update.php';
            return;
        }
        if (isset($_POST['capnhat'])){
            $tensp = trim($_POST['tensp']);
            $gia = trim($_POST['gia']);
            $mota = trim($_POST['mota']);
            $iddm = $_POST['iddm'];

            $hinh = $sanpham['img'] ?? '';

            if (isset($_FILES['imgproduct']) && $_FILES['imgproduct']['error'] === UPLOAD_ERR_OK){
                $newFileName = time() . '_' . basename(($_FILES['imgproduct']['name']));
                $target_dir =  "./uploads/imgproduct/";
                if (!is_dir($target_dir)){
                    mkdir($target_dir, 0777, true);
                }
                if (move_uploaded_file($_FILES["imgproduct"]["tmp_name"], $target_dir . $newFileName)){
                    $hinh = $newFileName;
                }else{
                    $thongbao = "lỗi up load ảnh";
                }
            }
            if (!empty($tensp) && !empty($gia) && !empty($iddm)){
                $this->model->update($id, $tensp, $gia, $hinh, $mota, $iddm);
                $thongbao = "Cập nhật thành công";
                $sanpham = $this->model->getOne($id);
            }else{
                $thongbao = "Vui lòng nhập đầy đủ thông tin";
            }
        }
        include_once './views/header.php';
        include './views/sanpham/update.php';
        }
    }    
}
?>