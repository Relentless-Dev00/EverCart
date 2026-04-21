<?php
// get_clothing.php

include('connection.php');

class ClothingProducts {
    private $conn;
    public $products;

    public function __construct($connection) {
        $this->conn = $connection;
        $this->fetchClothing();
        $this->handleAjaxRequest();
    }

    private function fetchClothing() {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE product_category = ? LIMIT 4");
        $category = 'clothing';
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $this->products = $stmt->get_result();
    }

    private function handleAjaxRequest() {
        if(isset($_GET['ajax']) && $_GET['ajax'] == 1) {
            header('Content-Type: application/json');
            $allProducts = $this->products->fetch_all(MYSQLI_ASSOC);
            echo json_encode($allProducts);
            exit;
        }
    }
}

// Instance
$clothingProductsInstance = new ClothingProducts($conn);
$clothing_products = $clothingProductsInstance->products;
