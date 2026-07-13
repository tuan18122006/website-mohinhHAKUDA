<?php
require_once __DIR__ . '/../commons/function.php';

class DanhMucModel{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }
    public function insert($tenloai)
    {
        $sql = "INSERT INTO danhmuc(name) VALUES(?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$tenloai]);
    }
    public function getAllDanhmuc()
    {
        $sql = "SELECT * FROM danhmuc ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getOneDanhmuc($id)
    {
        $sql = "SELECT * FROM danhmuc WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getAll()
    {
        $sql = "SELECT * FROM danhmuc ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function delete($id)
    {
        $sql = "DELETE FROM danhmuc WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }
        public function update($id, $tenloai)
    {
        $sql = "UPDATE danhmuc SET name = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$tenloai, $id]);
    }

    public function getOne($id)
    {
        $sql = "SELECT * FROM danhmuc WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>