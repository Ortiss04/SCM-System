<?php 
// Hiển thị lỗi để kiểm tra
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';
include 'header.php'; 

// Thiết lập múi giờ hiển thị
date_default_timezone_set('Asia/Ho_Chi_Minh');

// 1. Thống kê tổng quan
$count_p = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
$count_o = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc();
$sum_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'")->fetch_assoc();

// 2. Sản phẩm sắp hết hàng
$low_stock_res = $conn->query("SELECT p.name, s.quantity, p.min_stock FROM products p JOIN stocks s ON p.id = s.product_id WHERE s.quantity <= p.min_stock LIMIT 6");

// 3. 5 đơn hàng mới nhất
$recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
?>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        --success-gradient: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        --info-gradient: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
    }

    body { background-color: #f8f9fc; font-family: 'Inter', sans-serif; }
    
    .stat-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        text-decoration: none !important;
        display: block;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        filter: brightness(1.1);
    }

    .icon-shape {
        width: 48px;
        height: 48px;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bg-gradient-primary { background: var(--primary-gradient); }
    .bg-gradient-success { background: var(--success-gradient); }
    .bg-gradient-info { background: var(--info-gradient); }

    .card-title-custom {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.9;
    }

    .table-custom thead th {
        background-color: #f8f9fc;
        border-bottom: 2px solid #e3e6f0;
        color: #4e73df;
        font-weight: 700;
        font-size: 0.75rem;
    }

    .badge-status {
        padding: 0.5em 1em;
        font-weight: 600;
        border-radius: 8px;
        font-size: 0.75rem;
    }

    .progress-low-stock { height: 6px; border-radius: 10px; background-color: #eaecf4; }
</style>

<div class="container-fluid py-4 px-md-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Tổng quan hệ thống</h1>
        <div class="text-muted small"><i class="far fa-calendar-alt me-1"></i> <?= date('d/m/Y H:i') ?></div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-xl-4 col-md-6">
            <a href="products.php" class="card stat-card bg-gradient-primary text-white shadow h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="card-title-custom mb-1">Tổng sản phẩm</div>
                            <div class="h2 mb-0 fw-bold"><?= number_format($count_p['total'] ?? 0) ?></div>
                        </div>
                        <div class="icon-shape shadow">
                            <i class="fas fa-boxes fa-lg"></i>
                        </div>
                    </div>
                    
                </div>
            </a>
        </div>

        <div class="col-xl-4 col-md-6">
            <a href="orders.php" class="card stat-card bg-gradient-success text-white shadow h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="card-title-custom mb-1">Tổng đơn hàng</div>
                            <div class="h2 mb-0 fw-bold"><?= number_format($count_o['total'] ?? 0) ?></div>
                        </div>
                        <div class="icon-shape shadow">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                        </div>
                    </div>
                    
                </div>
            </a>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card stat-card bg-gradient-info text-white shadow h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="card-title-custom mb-1">Tổng doanh thu</div>
                            <div class="h2 mb-0 fw-bold"><?= number_format($sum_revenue['total'] ?? 0) ?> đ</div>
                        </div>
                        <div class="icon-shape shadow">
                            <i class="fas fa-wallet fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold text-primary"><i class="fas fa-list me-2"></i>Đơn hàng vừa thực hiện</h6>
                        <a href="orders.php" class="btn btn-sm btn-link text-decoration-none fw-bold">Xem tất cả</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">ID & KHÁCH HÀNG</th>
                                    <th>THỜI GIAN</th>
                                    <th class="text-end">TỔNG TIỀN</th>
                                    <th class="text-center">TRẠNG THÁI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($order = $recent_orders->fetch_assoc()): 
                                    // Chuyển đổi trạng thái sang Tiếng Việt
                                    $status_text = 'Không xác định';
                                    $status_class = 'bg-secondary';
                                    
                                    switch($order['status']) {
                                        case 'completed':
                                            $status_text = 'Thành công';
                                            $status_class = 'bg-success';
                                            break;
                                        case 'pending':
                                            $status_text = 'Chờ xử lý';
                                            $status_class = 'bg-warning text-dark';
                                            break;
                                        case 'cancelled':
                                            $status_text = 'Đã hủy';
                                            $status_class = 'bg-danger';
                                            break;
                                    }
                                ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-primary">#<?= $order['id'] ?></div>
                                        <div class="text-muted small"><?= htmlspecialchars($order['customer_name']) ?></div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold"><?= date('H:i', strtotime($order['created_at'])) ?></div>
                                        <div class="text-muted" style="font-size: 0.7rem;"><?= date('d/m/Y', strtotime($order['created_at'])) ?></div>
                                    </td>
                                    <td class="text-end fw-bold"><?= number_format($order['total_amount']) ?> đ</td>
                                    <td class="text-center">
                                        <span class="badge badge-status <?= $status_class ?>-subtle text-<?= strpos($status_class, 'success') !== false ? 'success' : (strpos($status_class, 'warning') !== false ? 'warning' : 'danger') ?>">
                                            <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> <?= $status_text ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 fw-bold text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Sản phẩm sắp hết</h6>
                </div>
                <div class="card-body px-0 pt-0">
                    <?php if($low_stock_res->num_rows > 0): ?>
                        <div class="list-group list-group-flush">
                        <?php while($row = $low_stock_res->fetch_assoc()): 
                            $percent = min(100, ($row['quantity'] / ($row['min_stock'] > 0 ? $row['min_stock'] : 1)) * 100);
                        ?>
                            <div class="list-group-item border-0 px-3 py-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="small fw-bold text-dark"><?= htmlspecialchars($row['name']) ?></span>
                                    <span class="small text-danger fw-bold"><?= $row['quantity'] ?> tồn</span>
                                </div>
                                <div class="progress progress-low-stock">
                                    <div class="progress-bar bg-danger" style="width: <?= $percent ?>%"></div>
                                </div>
                                <div class="text-muted mt-1" style="font-size: 0.65rem;">Ngưỡng tối thiểu: <?= $row['min_stock'] ?></div>
                            </div>
                        <?php endwhile; ?>
                        </div>
                        <div class="px-3 mt-3 pb-3">
                            <a href="inventory.php" class="btn btn-danger w-100 rounded-pill btn-sm fw-bold shadow-sm">NHẬP HÀNG NGAY</a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3 opacity-25"></i>
                            <p class="text-muted px-4">Tuyệt vời! Tất cả sản phẩm đều đủ tồn kho.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<a href="create_order.php" title="Tạo đơn hàng mới" class="btn btn-primary shadow-lg d-flex align-items-center justify-content-center" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; border-radius: 50%; z-index: 1000; transition: transform 0.2s;">
    <i class="fas fa-plus fa-lg"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>