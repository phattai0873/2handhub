<?php
require_once __DIR__ . '/../../models/user.php';

class LoginController { 

    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    public function index() {
        // $title = "Đăng nhập";
        // $view = __DIR__ . '/../../views/auth/login.php';
        // include __DIR__ .'/../../views/shared/layouts/admin/admin_layout.php';
        include __DIR__ . '/../../views/auth/login.php';    
    }


    public function login() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_POST['username']) || empty($_POST['password'])) {
            echo "Vui lòng nhập tài khoản và mật khẩu.";
            return;
        }

        $username = trim($_POST['username']);
        $password = $_POST['password'];
        
        $user = $this->userModel->getUserByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'id_role' => $user['id_role']
            ];

            if ($user['id_role'] == 1) {
                header("Location: /2handhub/publics/index.php?folder=admin&controller=dashboard&action=index");
                exit;
            } else {
                header("Location: /2handhub/publics/index.php?folder=user&controller=home&action=index");
                exit;
            }
        } else {
            echo "Sai tài khoản hoặc mật khẩu!";
        }
    }

}
