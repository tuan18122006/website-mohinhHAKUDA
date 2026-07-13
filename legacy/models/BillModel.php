<?php
    require_once __DIR__ . '/../commons/function.php';
    class BillModel{
    private $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function insertBill($hoten, $diachi, $email, $sdt, $pttt, $total, $iduser)
    {
        $sql = "INSERT INTO hoadon (hoten, diachi, email, sdt, pttt, total,iduser) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$hoten, $diachi, $email, $sdt, $pttt, $total, $iduser]);
        return $this->conn->lastInsertId();
    }

    public function insertCartDetail($idbill, $idsp, $tensp, $img, $gia, $soluong, $thanhtien)
    {
        $sql = "INSERT INTO chitiet_hoadon (idbill, idsp, tensp, img, gia, soluong, thanhtien) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idbill, $idsp, $tensp, $img, $gia, $soluong, $thanhtien]);
    }

    public function getBillById($id){
        $sql = "SELECT * FROM hoadon WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function getBillDetails($idbill){
        $sql = "SELECT * FROM chitiet_hoadon WHERE idbill = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idbill]);
        return $stmt->fetchAll();
    }

    public function getAllBills(){
        $sql = "SELECT hoadon.*, taikhoan.user FROM hoadon INNER JOIN taikhoan ON hoadon.iduser = taikhoan.id ORDER BY hoadon.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([]);
        return $stmt->fetchAll();
    }
    public function getOneBill($id){
        $sql = "SELECT * FROM hoadon WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function updateBillStatus($id, $trangthai){
        $sql = "UPDATE hoadon SET trangthai = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$trangthai, $id]);
    }
    public function deleteBill($id){
        $sql = "DELETE FROM hoadon WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([ $id]);
    }
        public function getBillsByUserId($iduser){
        $sql = "SELECT * FROM hoadon WHERE iduser = ? ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$iduser]);
        return $stmt->fetchAll();
    }
}
?>