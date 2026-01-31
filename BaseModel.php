<?php
class BaseModel {
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "buoi2_php");
        if ($this->conn->connect_error) {
            die("Lỗi kết nối DB");
        }
    }
}


