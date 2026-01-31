<?php
require_once "app/Models/Product.php";

class ProductController
{
    private $product;

    public function __construct()
    {
        $this->product = new Product();
    }
    public function index()
    {
        if (isset($_GET['keyword']) && $_GET['keyword'] !== "") {
            $products = $this->product->search($_GET['keyword']);
        } else {
            $products = $this->product->all();
        }

        require_once "app/Views/products/index.php";
    }


    public function delete()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $product = new Product();
            $product->delete($id);
        }

        header("Location: index.php?page=product-list");
        exit;
    }

    public function detail()
    {
        if (!isset($_GET['id'])) {
            echo "Thiếu ID";
            return;
        }

        $id = $_GET['id'];
        $product = new Product();
        $item = $product->find($id);

        require "app/Views/products/detail.php";
    }
    public function create()
    {
        require "app/Views/products/add.php";
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name  = trim($_POST['name'] ?? '');
            $price = trim($_POST['price'] ?? '');
            $image = trim($_POST['image'] ?? '');

            // validate cơ bản
            if ($name === '' || $price === '' || $image === '') {
                echo "Không được để trống dữ liệu";
                return;
            }

            $data = [
                'name'  => $name,
                'price' => (int)$price,
                'image' => $image
            ];

            $product = new Product();
            $product->insert($data);

            header("Location: index.php?page=product-list");
            exit;
        }
    }

    public function edit() {
        $id = $_GET['id'];
        $product = $this->model->find($id);
        require "app/Views/products/edit.php";
    }

    public function update() {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $image = $_POST['image'];

        $this->model->update($id, $name, $price, $image);
        header("Location: index.php?page=product-list");
    }

}
