<?php
// get_featured_products.php

include('connection.php');

class FeaturedProducts {
    private $conn;
    public $products;

    public function __construct($connection) {
        $this->conn = $connection;
        $this->fetchFeatured();
        $this->handleAjaxRequest();
    }

    private function fetchFeatured() {
        $stmt = $this->conn->prepare("SELECT * FROM products LIMIT 4");
        $stmt->execute();
        $this->products = $stmt->get_result();
    }

    private function handleAjaxRequest() {
        if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
            header('Content-Type: application/json');
            $allProducts = $this->products->fetch_all(MYSQLI_ASSOC);
            echo json_encode($allProducts);
            exit;
        }
    }
}

// Instance
$featuredProductsInstance = new FeaturedProducts($conn);
$featured_products = $featuredProductsInstance->products;
