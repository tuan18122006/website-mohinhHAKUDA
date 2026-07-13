<?php
require_once __DIR__ . '/../commons/function.php';

class UserModel{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function insertUser($user, $pass, $email)
    {
        $sql = "INSERT INTO taikhoan(user, pass, email) VALUES(?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$user, $pass, $email]);
    }

    public function checkUser($user, $pass)
    {
        $sql = "SELECT * FROM taikhoan WHERE user = ? AND pass = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$user, $pass]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            return $result;
        } else {
            return false;
        }
    }
    public function checkEmail($email){
        $sql = "SELECT * FROM taikhoan WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    }
    public function updatePassword($email, $new_pass){
        $sql = "UPDATE taikhoan SET pass = ? WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$new_pass, $email]);
    }

    public function updateUser($id, $user, $pass, $email){
        if (!empty($pass)){
            $sql = "UPDATE taikhoan SET user = ?, pass = ?, email = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$user, $pass, $email, $id]);
        }else{
            $sql = "UPDATE taikhoan SET user = ?, email = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$user, $email, $id]);
        }
    }
    public function getOne($id){
        $sql = "SELECT * FROM taikhoan WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getAllUsers(){
        $sql = "SELECT * FROM taikhoan ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function deleteUser($id){
        $sql = "DELETE FROM taikhoan WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }
}
?>