<?php 
require_once __DIR__ . '/../commons/function.php';

class SanPhamModel{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function insert($tensp,$gia,$hinh,$mota,$iddm)
    {
        $sql = "INSERT INTO sanpham(name, price, img, mota, iddm) VALUES(?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$tensp, $gia, $hinh, $mota, $iddm]);
    }

    public function getAllClient(){
        $sql = "SELECT sanpham.*, danhmuc.name AS tendm
        FROM sanpham
        LEFT JOIN danhmuc ON sanpham.iddm = danhmuc.id
        ORDER BY sanpham.id DESC
        LIMIT 12";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getTop10()
    {
        $sql = "SELECT sanpham.*, danhmuc.name AS tendm 
                FROM sanpham 
                LEFT JOIN danhmuc ON sanpham.iddm = danhmuc.id 
                ORDER BY luotxem DESC 
                LIMIT 8";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getAll(){
        $sql = "SELECT sanpham.*, danhmuc.name AS tendm
        FROM sanpham
        LEFT JOIN danhmuc ON sanpham.iddm = danhmuc.id
        ORDER BY sanpham.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function delete($id){
        $sql = "DELETE FROM sanpham WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }

    public function getOne($id){
        $sql ="SELECT * FROM sanpham WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function getOneProduct($id){
        $sql ="SELECT sanpham.*, danhmuc.name AS tendm 
                FROM sanpham 
                LEFT JOIN danhmuc ON sanpham.iddm = danhmuc.id 
                WHERE sanpham.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    public function updateLuotxem($id){
        $sql = "UPDATE sanpham SET luotxem = luotxem + 1 WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
    public function getProductsByCategoryId($iddm, $excludeId = null){
        $sql = "SELECT * FROM sanpham WHERE iddm = :iddm";
        if ($excludeId) {
            $sql .= " AND id != :excludeId";
        }
        $sql .= " ORDER BY luotxem DESC LIMIT 4";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':iddm', $iddm, PDO::PARAM_INT);
        if ($excludeId) {
            $stmt->bindParam(':excludeId', $excludeId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function update($id, $tensp, $gia, $hinh, $mota, $iddm){
        if (!empty($hinh)){
            $sql = "UPDATE sanpham 
                    SET name = ?, price = ?, img = ?, mota = ?, iddm = ? 
                    WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$tensp, $gia, $hinh, $mota, $iddm, $id]);
        }else{
            $sql ="UPDATE sanpham 
                    SET name = ?, price = ?, mota = ?, iddm = ? 
                    WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$tensp, $gia, $mota, $iddm, $id]);
        }
    }
    public function loadAllProducts($kyw = "", $iddm = 0)
    {
        $sql = "SELECT sanpham.*, danhmuc.name AS tendm 
                FROM sanpham 
                LEFT JOIN danhmuc ON sanpham.iddm = danhmuc.id 
                WHERE 1"; 
        if ($kyw != "") {
            $sql .= " AND sanpham.name LIKE :kyw";
        }
        if ($iddm > 0) {
            $sql .= " AND sanpham.iddm = :iddm";
        }
        $sql .= " ORDER BY sanpham.id DESC";
        $stmt = $this->conn->prepare($sql);
        if ($kyw != "") {
            $stmt->bindValue(':kyw', '%' . $kyw . '%', PDO::PARAM_STR);
        }
        if ($iddm > 0) {
            $stmt->bindValue(':iddm', $iddm, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>