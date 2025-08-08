<?php
require_once __DIR__ . '/../../models/userAddress.php';

class UserAddressController {
    private $userAddressModel;

    public function __construct($pdo) {
        $this->userAddressModel = new UserAddress($pdo);
    }

    public function getUserAddressById() {
        $address = $this->userAddressModel->getAddressByUserId(userId: $_GET('id'));
        if ($address) {
            include __DIR__ . '/../../views/user/user_address.php';
        } else {
            echo "Địa chỉ không tồn tại.";
        }
    }
}