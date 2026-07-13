<?php
require_once './models/DanhMucModel.php';
class DanhmucController{
    private $model;

    public function __construct()
    {
        $this->model = new DanhMucModel();
    }
    public function listDanhMuc()
    {
        $listdanhmuc = $this->model->getAll();
        include_once './views/header.php'; 
        include 'views/danhmuc/list.php';
    }


    public function addDanhMuc()
    {
        $thongbao = "";

        if (isset($_POST['themoi'])) {
            $tenloai = trim($_POST['tenloai']);

            if (!empty($tenloai)) {
                $this->model->insert($tenloai);
                $thongbao = "Thêm thành công!";
            } else {
                $thongbao = "Vui lòng nhập tên loại!";
            }
        }

        include_once './views/header.php'; 
        include_once './views/danhmuc/add.php'; 
    }
    public function delete_multi()
    {
        if (isset($_POST['ids'])) {
            foreach ($_POST['ids'] as $id) {
            $this->model->delete($id);

            }
        }
        header('Location: index.php?act=listdm');
    }
    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
        }
        header('Location: index.php?act=listdm');
        exit;
    }
    public function updateDanhMuc()
{
    $thongbao = "";
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $danhmuc = $this->model->getOne($id);

        if (!$danhmuc) {
            $thongbao = " Không tìm thấy danh mục!";
            include_once './views/header.php';
            include_once './views/danhmuc/update.php';
            return;
        }

        if (isset($_POST['capnhat'])) {
            $tenloai = trim($_POST['tenloai']);
            if (!empty($tenloai)) {
                $this->model->update($id, $tenloai);
                $thongbao = " Cập nhật thành công!";
                $danhmuc = $this->model->getOne($id);
            } else {
                $thongbao = " Vui lòng nhập tên loại!";
            }
        }
    }
        include_once './views/header.php';
        include_once './views/danhmuc/update.php';
    
}

}
?>