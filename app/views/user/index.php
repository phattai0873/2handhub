<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
        body { font-family: Arial; }
        .product-list { display: flex; flex-wrap: wrap; gap: 20px; }
        .product-item {
            border: 1px solid #ccc;
            padding: 15px;
            width: 200px;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        .product-item h3 {
            margin: 0 0 10px;
            font-size: 18px;
        }
        .product-item p {
            margin: 5px 0;
        }
        .product-item img {
            max-width: 100%;
            height: auto;   
            border-radius: 5px;
        }
</style>
<div class="container my-4">
    <div class="bg-light p-4 text-center rounded mb-4">
        <h3 class="mb-0">Banner</h3>
    </div>

    <h3 class="mb-4 text-center">Sản phẩm</h3>

    <div class="row justify-content-center g-4">
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 col-sm-6">
                <a href="/2handhub/publics/index.php?folder=user&controller=ProductDetail&action=detail&id=<?php echo $product['product_id']; ?>" class="text-decoration-none text-dark">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo $product['image_url'] ?? 'default.jpg'; ?>" class="card-img-top" alt="Ảnh sản phẩm">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                            <p class="card-text text-primary fw-bold">
                                Giá: <?php echo number_format($product['price']); ?> đ
                            </p>
                            <p class="card-text small text-muted">
                                <?php echo htmlspecialchars($product['description']); ?>
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>