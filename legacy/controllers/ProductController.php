<?php
    require_once './models/SanPhamModel.php';
    require_once './models/DanhMucModel.php';

    class ProductController{
        private $model;
        private $dmmodel;

        public function __construct()
        {
            $this->model = new SanPhamModel();
            $this->dmmodel = new DanhMucModel(); 
        }

        public function home(){
            $listsanpham = $this->model->getAllClient();
            $dmsp = $this->dmmodel->getAllDanhmuc();

            $top10sp = $this->model->getTop10();
        include_once './clients/header.php';
        include_once './clients/home.php'; 
        include_once './clients/footer.php';   
        }
        public function admin(){
        include_once './views/header.php';
        include_once './views/home.php'; 
        include_once './views/footer.php';
        }

        public function detail()
        {
            if (isset($_GET['id']) && $_GET['id'] > 0) {
                $id = $_GET['id'];
                $sanpham = $this->model->getOneProduct($id);

                if ($sanpham) {
                    $this->model->updateLuotxem($id); 
                    $splienquan = $this->model->getProductsByCategoryId($sanpham['iddm'], $id);
                    $dmsp = $this->dmmodel->getAllDanhmuc();
                    $top10sp = $this->model->getTop10(); 
                    
                    include_once './clients/header.php';
                    include_once './clients/sanphamct.php';
                    include_once './clients/footer.php';
                } else {
                    echo "Sản phẩm không tồn tại.";
                }
            } else {
                header('Location: index.php');
            }
        }
        public function listByDm(){

            $kyw = isset($_POST['kyw']) ? $_POST['kyw'] : "";
            
            $iddm = isset($_GET['iddm']) ? (int)$_GET['iddm'] : 0;
            
            $listsanpham = $this->model->loadAllProducts($kyw, $iddm); 
            
            $dmsp = $this->dmmodel->getAllDanhmuc();
            $top10sp = $this->model->getTop10();
            $tendm = "Tất cả sản phẩm";

            if ($iddm > 0) {
                $dm_info = $this->dmmodel->getOneDanhmuc($iddm);
                if ($dm_info) {
                    $tendm = $dm_info['name'];
                }
            } else if ($kyw != "") {
                $tendm = "Kết quả tìm kiếm cho: " . $kyw;
            }

            include_once './clients/header.php';
            include_once './clients/sanpham.php'; 
            include_once './clients/footer.php';
        }
    }
?>