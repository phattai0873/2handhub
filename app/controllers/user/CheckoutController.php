<?php
require_once __DIR__ . '/../../models/product.php';
require_once __DIR__ . '/../../models/cart.php';
require_once __DIR__ . '/../../models/order.php';
require_once __DIR__ . '/../../models/userAddress.php';
require_once __DIR__ . '/../../models/paymentMethods.php';

class CheckoutController {
    private $pdo;
    private $productModel;
    private $cartModel;
    private $orderModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->productModel = new Product($pdo);
        $this->cartModel = new Cart();
        $this->orderModel = new OrderModel($pdo);
    }

    public function index() {
        session_start();
        if (empty($_SESSION['user']['user_id'])) {
            header("Location: /2handhub/publics/index.php?folder=auth&controller=login&action=index");
            exit;
        }

        $cartItems = $this->cartModel->getCartItems();
        if (empty($cartItems)) {
            echo "Giỏ hàng trống. Vui lòng thêm sản phẩm trước khi thanh toán.";
            return;
        }

        $addressModel = new UserAddress($this->pdo);
        $addresses = $addressModel->getAddressByUserId($_SESSION['user']['user_id']);

        $paymentModel = new PaymentMethods($this->pdo);
        $paymentMethods = $paymentModel->get_payment_methods();

        $productModel = new Product($this->pdo);

        $selectedProducts = $_POST['selected_products'] ?? [];

        $view = __DIR__ . '/../../views/user/checkout.php';
        include __DIR__ . '/../../views/shared/layouts/user/user_layout.php';
    }

    public function processCheckout() {
        $checkout = $this->orderModel->createOrder(
            $_SESSION['user_id'],
            $_POST['total_price']
        );
    }
}
