<?php
    require_once __DIR__.'/../../models/product.php';

class HomeController {  

    private $productModel;
    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
    }

    public function index() {
        $products = $this->productModel->getAll();

        if ($products) {
            $view = __DIR__.'/../../views/user/index.php';
            include __DIR__ .'/../../views/shared/layouts/user/user_layout.php';
        } else {
            echo "Không có sản phẩm nào.";
        }
    }
}