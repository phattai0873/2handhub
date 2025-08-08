<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>2HandHub - Mua Bán Đồ Cũ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f5f7fa;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      line-height: 1.6;
    }

    .top-bar {
      background: linear-gradient(90deg, #0d6efd, #1b74e4);
      color: white;
      padding: 10px 0;
      font-size: 14px;
    }

    .top-bar .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .top-bar a {
      color: white;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .top-bar a:hover {
      color: #e9ecef;
    }

    .site-header {
      background-color: white;
      padding: 20px 0;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .site-header h1 {
      font-size: 32px;
      font-weight: 700;
      color: #0d6efd;
      margin: 0;
      letter-spacing: -0.5px;
    }

    .search-form {
      max-width: 400px;
      width: 100%;
      height: 40px;
    }

    .search-form input {
      border-radius: 25px 0 0 25px;
      border: 1px solid #dee2e6;
      padding: 8px 15px;
    }

    .search-form button {
      border-radius: 0 25px 25px 0;
      padding: 8px 20px;
      transition: background-color 0.2s ease;
    }

    .navbar-store {
      background: #0d6efd;
      padding: 12px 0;
    }

    .navbar-store .nav-link {
      color: white !important;
      font-weight: 500;
      padding: 10px 20px;
      border-radius: 8px;
      transition: background-color 0.2s ease;
    }

    .navbar-store .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.1);
      text-decoration: none;
    }

    .product-card {
      border: none;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background-color: white;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    .product-img {
      height: 200px;
      object-fit: cover;
      width: 100%;
    }

    .product-info {
      padding: 15px;
    }

    .product-info h5 {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 8px;
      color: #333;
    }

    .product-info .price {
      color: #dc3545;
      font-weight: 700;
      font-size: 18px;
    }

    .footer {
      background: linear-gradient(90deg, #0d6efd, #1b74e4);
      color: white;
      padding: 40px 0;
      margin-top: 60px;
    }

    .footer a {
      color: #e9ecef;
      text-decoration: none;
    }

    .footer a:hover {
      color: white;
      text-decoration: underline;
    }

    .footer .social-icons a {
      font-size: 20px;
      margin: 0 10px;
    }

    @media (max-width: 768px) {
      .site-header h1 {
        font-size: 24px;
      }

      .search-form {
        margin-top: 15px;
      }

      .navbar-store .nav-link {
        padding: 8px 15px;
      }

      .product-img {
        height: 150px;
      }
    }
  </style>
</head>
<body>

<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<div class="top-bar">
  <div class="container">
    <div><strong>2HandHub - Chợ đồ cũ chất lượng</strong></div>
    <div class="d-flex gap-3 align-items-center">
      <?php
      if (session_status() === PHP_SESSION_NONE) session_start();

      if (isset($_SESSION['user'])) {
          echo '<span class="text-white">Xin chào, ' . htmlspecialchars($_SESSION['user']['username']) . '</span>';
          echo '<a href="index.php?folder=auth&controller=logout&action=index"><i class="fas fa-sign-out-alt me-1"></i>Đăng xuất</a>';
      } else {
          echo '<span class="text-white">Chào mừng bạn đến với 2HandHub</span>';
          echo '<a href="index.php?folder=auth&controller=register&action=index><i class="fas fa-user-plus me-1"></i>Đăng ký</a>';
          echo '<a href="index.php?folder=auth&controller=login&action=index"><i class="fas fa-sign-in-alt me-1"></i>Đăng nhập</a>';
      }
      ?>
      <a href="index.php?folder=user&controller=cart&action=index">
        <i class="fas fa-shopping-cart me-1"></i>
        Giỏ hàng (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)
      </a>
    </div>
  </div>
</div>
<header class="site-header">
  <div class="container d-flex justify-content-between align-items-center flex-wrap">
    <h1>2HandHub</h1>
    <form class="search-form d-flex" action="index.php" method="get">
      <input type="hidden" name="action" value="search">
      <input type="text" name="query" class="form-control" placeholder="Tìm sản phẩm...">
      <button type="submit" class="btn btn-success"><i class="fas fa-search"></i>
</button>
    </form>
  </div>
</header>

<nav class="navbar navbar-expand navbar-store">
  <div class="container">
    <ul class="navbar-nav mx-auto gap-2">
      <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>Trang chủ</a></li>
      <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-list me-1"></i>Danh mục</a></li>
      <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-star me-1"></i>Sản phẩm mới</a></li>
      <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-envelope me-1"></i>Liên hệ</a></li>
    </ul>
  </div>
</nav>

<!-- Main content -->
<main class="container py-5">
  <?php include $view; ?>
</main>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-3">
        <h5>2HandHub</h5>
        <p>Nền tảng mua bán đồ cũ uy tín, chất lượng. Kết nối người bán và người mua một cách dễ dàng.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Liên kết nhanh</h5>
        <ul class="list-unstyled">
          <li><a href="#">Chính sách bảo mật</a></li>
          <li><a href="#">Điều khoản sử dụng</a></li>
          <li><a href="#">Hướng dẫn mua hàng</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Liên hệ</h5>
        <p>Email: support@2handhub.com</p>
        <p>Hotline: 0123 456 789</p>
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
    <hr class="bg-light">
    <p class="text-center mb-0">&copy; 2025 - 2HandHub - Nền tảng đồ cũ tin cậy</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>