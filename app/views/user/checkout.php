
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container my-4">
    <h3 class="mb-3">Chọn địa chỉ giao hàng</h3>

    <?php if (!empty($addresses)): ?>
        <div class="list-group mb-4">
            <?php foreach ($addresses as $address): ?>
                <label class="list-group-item d-flex justify-content-between align-items-center">
                    <input 
                        type="radio" 
                        name="address_id" 
                        value="<?= $address['address_id']; ?>" 
                        required
                        <?= $address['is_default'] ? 'checked' : ''; ?>
                        class="form-check-input me-2"
                    >
                    <span>
                        <?= htmlspecialchars($address['address_line']) . ', ' . 
                             htmlspecialchars($address['ward']) . ', ' . 
                             htmlspecialchars($address['district']) . ', ' . 
                             htmlspecialchars($address['city']); ?>
                        <?= $address['is_default'] ? '<strong> (Mặc định)</strong>' : ''; ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Bạn chưa có địa chỉ giao hàng nào. 
            <a href="/2handhub/publics/index.php?action=addAddressForm" class="alert-link">Thêm địa chỉ mới</a>
        </div>
    <?php endif; ?>

    <h3 class="mb-3">Sản phẩm bạn đã chọn mua</h3>
    <ul class="list-group mb-4">
        <?php foreach ($selectedProducts as $productId): 
            $product = $productModel->getProductById($productId);
            $quantity = $_SESSION['cart'][$productId] ?? 1;
        ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?php if ($product): ?>
                    <?= htmlspecialchars($product['product_name']); ?>
                    <span class="badge bg-primary rounded-pill">SL: <?= $quantity; ?></span>
                    <input type="hidden" name="selected_products[<?= $productId; ?>]" value="<?= $quantity; ?>">
                <?php else: ?>
                    <span class="text-danger">Sản phẩm không tồn tại (ID: <?= $productId; ?>)</span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <form action="/2handhub/publics/index.php?action=checkout" method="post">
        <div class="mb-3">
            <label for="paymethod_id" class="form-label">Phương thức thanh toán:</label>
            <select name="paymethod_id" id="paymethod_id" class="form-select" required>
                <?php 
                $selectedPayMethod = $_POST['paymethod_id'] ?? 1;
                foreach ($paymentMethods as $method): ?>
                    <option value="<?= $method['paymethod_id']; ?>"
                        <?= $method['paymethod_id'] == $selectedPayMethod ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($method['method_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Xác nhận đặt hàng</button>
    </form>
</div>
