<?php
    require_once __DIR__ . '/../../models/product.php';

class ProductDetailController {

    private $productModel;
    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
    }
    public function detail() {
        $product = $this->productModel->getProductById($_GET['id']);
        if ($product) {
            include __DIR__ . '/../../views/user/product_detail.php';
        } else {
            echo "Sản phẩm không tồn tại.";
        }
    }
}



