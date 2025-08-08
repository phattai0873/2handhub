<h2>Giỏ hàng</h2>
<?php if (!empty($products)): ?>
    <form action="/2handhub/publics/index.php?floder=user&controller=checkout&action=index" method="post">
        <ul>
            <?php foreach ($products as $product): ?>
                <li>
                    <label>
                        <input type="checkbox" name="selected_products[]" value="<?= $product['id'] ?>">
                        <?= htmlspecialchars($product['name']) ?>
                    </label>
                    - Số lượng: <?= $product['quantity'] ?>
                    <a href="/2handhub/publics/index.php?action=removeFromCart&id=<?= $product['id'] ?>">Xóa</a>
                </li>
            <?php endforeach; ?>
        </ul>
        <button type="submit">Thanh toán</button>
    </form>
<?php else: ?>
    <p>Giỏ hàng trống.</p>
<?php endif; ?>
