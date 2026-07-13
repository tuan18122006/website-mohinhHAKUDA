<?php
class ClientController{
    private $model;
    private $dmmodel;

    public function __construct()
    {
        
        $this->model = new SanPhamModel();
        $this->dmmodel = new DanhMucModel();

    }
    public function Chitiet(){
        $listsanpham = $this->model->getAllClient();
        $dmsp = $this->dmmodel->getAllDanhmuc();

        $top10sp = $this->model->getTop10();
        include './clients/header.php';
        include './clients/sanphamct.php';
        include './clients/footer.php';
    }
    public function gioiThieu(){
        $dmsp = $this->dmmodel->getAllDanhmuc();
        $top10sp = $this->model->getTop10();
        include './clients/header.php';
        include './clients/gioithieu.php';
        include './clients/footer.php';
    }
        public function lienHe(){
        $dmsp = $this->dmmodel->getAllDanhmuc();
        $top10sp = $this->model->getTop10();
        include './clients/header.php';
        include './clients/lienhe.php';
        include './clients/footer.php';
    }
        public function gopY(){
        $dmsp = $this->dmmodel->getAllDanhmuc();
        $top10sp = $this->model->getTop10();
        include './clients/header.php';
        include './clients/gopy.php';
        include './clients/footer.php';
    }
        public function hoiDap(){
        $dmsp = $this->dmmodel->getAllDanhmuc();
        $top10sp = $this->model->getTop10();
        include './clients/header.php';
        include './clients/hoidap.php';
        include './clients/footer.php';
    }
}
?>