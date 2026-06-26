<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra quyền đăng nhập
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống SCM - Quản lý chuỗi cung ứng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Arial, sans-serif; }
        .navbar-brand { font-weight: bold; color: #fff !important; }
        .nav-link { color: rgba(255,255,255,0.8) !important; transition: all 0.3s; }
        .nav-link:hover { color: #fff !important; }
        /* Style riêng cho phần Admin */
        .admin-section {
            border-left: 1px solid rgba(255,255,255,0.2);
            margin-left: 15px;
            padding-left: 15px;
        }
        @media (max-width: 991px) {
            .admin-section {
                border-left: none;
                margin-left: 0;
                padding-left: 0;
                border-top: 1px solid rgba(255,255,255,0.1);
                margin-top: 10px;
                padding-top: 10px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-boxes-stacked me-2"></i> SCM MANAGER
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="fas fa-chart-line me-1"></i> Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="products.php"><i class="fas fa-box me-1"></i> Sản phẩm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="inventory.php"><i class="fas fa-warehouse me-1"></i> Kho hàng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="orders.php"><i class="fas fa-file-invoice-dollar me-1"></i> Đơn hàng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="history.php"><i class="fas fa-history me-1"></i> Lịch sử kho</a>
                </li>

                <li class="nav-item admin-section d-flex align-items-center">
                    <span class="nav-link disabled text-white-50 me-2">
                        <i class="fas fa-user-circle me-1"></i> <?= $_SESSION['admin_name'] ?>
                    </span>
                    <a class="btn btn-sm btn-outline-danger" href="logout.php">
                        <i class="fas fa-sign-out-alt me-1"></i> Thoát
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>