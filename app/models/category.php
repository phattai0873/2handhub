<?php

class Category{

    private $pdo;
    private $tablename = 'categories';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->tablename}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($name_category) {
        $stmt = $this->pdo->prepare("INSERT INTO {$this->tablename} (name_category) VALUES (?)");
        return $stmt->execute([$name_category]);
    }
    
    public function update($id_cate, $name_category) {
        $stmt = $this->pdo->prepare("UPDATE {$this->tablename} SET name_category = ? WHERE id_cate = ?");
        return $stmt->execute([$name_category, $id_cate]);
    }

    public function delete($id_cate) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->tablename} WHERE id_cate = ?");
        return $stmt->execute([$id_cate]);
    }
}