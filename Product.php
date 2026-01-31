<?php
require_once "BaseModel.php";
class Product extends BaseModel{

    public function all()
    {
        $sql = "SELECT * FROM products";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id = $id";
        return $this->conn->query($sql);
    }

    public function find($id) {
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $name, $price, $image) {
        $sql = "UPDATE products SET name=?, price=?, image=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sisi", $name, $price, $image, $id);
        return $stmt->execute();
    }
    public function insert($data)
    {
        $sql = "INSERT INTO products (name, price, image)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("Lỗi prepare: " . $this->conn->error);
        }

        $stmt->bind_param(
            "sis",
            $data['name'],
            $data['price'],
            $data['image']
        );

        return $stmt->execute();
    }
    public function search($keyword)
    {
        $sql = "SELECT * FROM products WHERE name LIKE ?";
        $stmt = $this->conn->prepare($sql);

        $key = "%" . $keyword . "%";
        $stmt->bind_param("s", $key);

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }



}
