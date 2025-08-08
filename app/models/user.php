<?php

class User {

    private $pdo;
    private $tablename = 'users';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getUserByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->tablename} WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function createUser($data) {
        $stmt = $this->pdo->prepare("INSERT INTO {$this->tablename} (username, password, email, phone, address, role_id) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['username'],
            $data['password'],
            $data['email'],
            $data['phone'],
            $data['address'],
            $data['role_id']
        ]);
    }
}