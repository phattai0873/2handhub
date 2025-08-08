<?php
require_once __DIR__ . '/../../config/db_connect.php';

class Product {
    private $pdo;
    private $tablename = 'products';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->prepare("
            SELECT 
                {$this->tablename}.*, 
                categories.category_name
            FROM {$this->tablename}
            LEFT JOIN categories ON {$this->tablename}.category_id = categories.category_id
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProductById($product_id) {
        $stmt = $this->pdo->prepare("
            SELECT {$this->tablename}.*, categories.category_name
            FROM {$this->tablename}
            LEFT JOIN categories ON {$this->tablename}.category_id = categories.category_id
            WHERE {$this->tablename}.product_id = ?
        ");
        $stmt->execute([$product_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProductByCategory($category_id) {
        $stmt = $this->pdo->prepare("
            SELECT 
                {$this->tablename}.*, 
                categories.category_name, 
            FROM {$this->tablename}
            LEFT JOIN categories ON {$this->tablename}.category_id = categories.category_id
            WHERE {$this->tablename}.category_id = ?
        ");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createProduct($data) {
        $stmt = $this->pdo->prepare("INSERT INTO {$this->tablename} (product_name, description, price, category_id, image_url) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['product_name'],
            $data['description'],
            $data['price'],
            $data['category_id'],
            $data['image_url']
        ]);
    }

    public function updateProduct($data) {
        $stmt = $this->pdo->prepare("UPDATE {$this->tablename} SET product_name = ?, description = ?, price = ?, category_id = ?, status_id =? , image_url = ? WHERE product_id = ?");
        return $stmt->execute([
            $data['product_name'],
            $data['description'],
            $data['price'],
            $data['category_id'],
            $data['status_id'],
            $data['image_url'],
            $data['product_id']
        ]);
    }

    public function deleteProduct($product_id) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->tablename} WHERE product_id = ?");
        return $stmt->execute([$product_id]);
    }
}
