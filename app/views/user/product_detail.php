
<div class="container-product-detail">
    <h1>Chi tiết sản phẩm</h1>
    <?php if ($product): ?>
        <div class="product-detail">
            <img src="./../uploads/<?php echo $product['image_url'] ?? 'default.jpg'; ?>" alt="Ảnh sản phẩm">
            <h2><?php echo htmlspecialchars($product['product_name']); ?></h2>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
            <p>Giá: <?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</p>
            <p>Danh mục: <?php echo htmlspecialchars($product['category_name']); ?></p>
        </div>
    <?php else: ?>
        <p>Sản phẩm không tồn tại.</p>
    <?php endif; ?>

    <div class="actions">
    <form action="/2handhub/publics/index.php?folder=user&controller=cart&action=add&id=<?php echo $product['product_id']; ?>" method="post">
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="btn">Thêm vào giỏ hàng</button>
    </form>       
    <a href="/2handhub/publics/index.php?folder=user&controller=home&action=index" class="btn">Quay lại danh sách sản phẩm</a>

</div>