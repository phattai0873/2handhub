<!-- <?php

class OrderModel {
    private $orderModel;

    public function __construct($pdo) {
        $this->orderModel = $pdo;
    }

    public function createOrder($userId, $totalAmount,) {
        $sql = "INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 0)";
        $stmt = $this->orderModel->prepare($sql);
        return $stmt->execute([
            $userId,
            $totalAmount
        ])->get_result()->fetch_assoc();
    }

    public function getOrderById($orderId) {
        $sql = "SELECT * FROM orders WHERE id = ?";
        $stmt = $this->orderModel->prepare($sql);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}


?> -->