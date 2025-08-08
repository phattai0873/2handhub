<?php
require_once __DIR__ . '/../../models/Cart.php';
require_once __DIR__ . '/../../models/product.php';
class CartController {
    private $cartModel;
    private $productModel;

    public function __construct($pdo) {
        $this->cartModel = new Cart();
        $this->productModel = new Product($pdo);
    }
    
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $cartItems = $this->cartModel->getCartItems();
        $productsInCart = [];

        foreach ($cartItems as $productId => $quantity) {
            $product = $this->productModel->getProductById($productId);
            if ($product) {
                $productsInCart[] = [
                    'id' => $productId,
                    'name' => $product['product_name'],
                    'quantity' => $quantity
                ];
            }
        }

        $products = $productsInCart;
        $view = __DIR__ . '/../../views/user/cart.php';
        include __DIR__ . '/../../views/shared/layouts/user/user_layout.php';
    }


    public function add( $quantity = 1) {
        if(session_status() === PHP_SESSION_NONE) {          
            session_start();
        }
        $this->cartModel->addToCart($_GET['id'], $quantity);
        header('Location: /2handhub/publics/index.php?folder=user&controller=cart&action=index');
    }

    public function remove() {
        if(session_status() === PHP_SESSION_NONE) {          
            session_start();
        }        
        $this->cartModel->removeFromCart($_GET['id']);
        header('Location: /2handhub/publics/index.php?folder=user&controller=cart&action=index');
    }

    public function update($quantity) {
        if(session_status() === PHP_SESSION_NONE) {          
            session_start();
        }
        $this->cartModel->updateQuantity($_GET['id'], $quantity);
        header('Location: /2handhub/publics/index.php?folder=user&controller=cart&action=index');
    }
}
