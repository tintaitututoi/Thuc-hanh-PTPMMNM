<?php
require_once 'app/models/ProductModel.php';

class ProductController {
    private $products = [];

    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        if (isset($_SESSION['products'])) {
            $this->products = $_SESSION['products'];
        }
    }

    public function index() { $this->list(); }

    public function list() {
        $products = $this->products;
        include 'app/views/product/list.php';
    }

    public function add() {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];

            // Kiểm tra ràng buộc dữ liệu [cite: 315, 317, 405-413]
            if (empty($name) || strlen($name) < 10 || strlen($name) > 100) {
                $errors[] = 'Tên sản phẩm phải từ 10-100 ký tự.';
            }
            if (!is_numeric($price) || $price <= 0) {
                $errors[] = 'Giá phải là số dương lớn hơn 0.';
            }

            if (empty($errors)) {
                $id = count($this->products) + 1;
                $product = new ProductModel($id, $name, $description, $price);
                $this->products[] = $product;
                $_SESSION['products'] = $this->products;
                header('Location: /project1/Product/list');
                exit();
            }
        }
        include 'app/views/product/add.php';
    }

    // Chức năng Sửa [cite: 424-446]
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            foreach ($this->products as $key => $product) {
                if ($product->getID() == $id) {
                    $this->products[$key]->setName($_POST['name']);
                    $this->products[$key]->setDescription($_POST['description']);
                    $this->products[$key]->setPrice($_POST['price']);
                    break;
                }
            }
            $_SESSION['products'] = $this->products;
            header('Location: /project1/Product/list');
            exit();
        }
        // Tìm sản phẩm để hiển thị lên form sửa
        foreach ($this->products as $product) {
            if ($product->getID() == $id) {
                include 'app/views/product/edit.php';
                return;
            }
        }
    }

    // Chức năng Xóa [cite: 447-457]
    public function delete($id) {
        foreach ($this->products as $key => $product) {
            if ($product->getID() == $id) {
                unset($this->products[$key]);
                break;
            }
        }
        $_SESSION['products'] = array_values($this->products);
        header('Location: /project1/Product/list');
        exit();
    }
}