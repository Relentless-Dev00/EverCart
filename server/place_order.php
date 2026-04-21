<?php
session_start();
include('connection.php');

class Order {
    private $conn;
    private $userId;
    private $orderCost;
    private $orderDate;
    private $orderStatus;

    public function __construct($conn, $userId = 0) {
        $this->conn = $conn;
        $this->userId = $userId;
        $this->orderDate = date('Y-m-d H:i:s');
        $this->orderStatus = 'on_hold';
        $this->orderCost = $_SESSION['total'] ?? 0;
    }

    public function place($userInfo, $cart) {
        if ($this->orderCost <= 0) {
            die("Error: Cart is empty or total not set.");
        }

        // Insert order
        $stmt = $this->conn->prepare("INSERT INTO orders 
            (order_cost, order_status, user_id, user_phone, user_city, user_address, order_date)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            'isisiss',
            $this->orderCost,
            $this->orderStatus,
            $this->userId,
            $userInfo['phone'],
            $userInfo['city'],
            $userInfo['address'],
            $this->orderDate
        );

        if (!$stmt->execute()) {
            die("Error placing order: " . $stmt->error);
        }

        $orderId = $stmt->insert_id;

        // Insert order items
        if (!empty($cart)) {
            $itemStmt = $this->conn->prepare("INSERT INTO order_items 
                (order_id, product_id, product_name, product_image, user_id, quantity, order_date)
                VALUES (?, ?, ?, ?, ?, ?, ?)");

            foreach ($cart as $item) {
                $quantity = $item['product_quantity'] ?? 1;
                $itemStmt->bind_param(
                    'iissiis',
                    $orderId,
                    $item['product_id'],
                    $item['product_name'],
                    $item['product_image'],
                    $this->userId,
                    $quantity,
                    $this->orderDate
                );

                if (!$itemStmt->execute()) {
                    echo "Error inserting product {$item['product_name']}: " . $itemStmt->error;
                }
            }

            $itemStmt->close();
        }

        $stmt->close();

        // Clear cart
        unset($_SESSION['cart']);

        // Return order ID for payment page or confirmation
        return $orderId;
    }
}

// Collect user info safely
$userInfo = [
    'name'    => $_POST['name'] ?? '',
    'email'   => $_POST['email'] ?? '',
    'phone'   => $_POST['phone'] ?? '',
    'city'    => $_POST['city'] ?? '',
    'address' => $_POST['address'] ?? ''
];

if (isset($_POST['place_order'])) {
    $userId = $_SESSION['user_id'] ?? 0;
    $order = new Order($conn, $userId);
    $orderId = $order->place($userInfo, $_SESSION['cart']);

    $conn->close();

    // Redirect to payment page
    header("Location: ../payment.php?order_status=Order Placed Successfully&order_id={$orderId}");
    exit();
}
