<?php 
include 'db.php'; 
include 'header.php'; 

// Thiết lập múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

// 1. Xử lý logic tìm kiếm
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where_clause = "";

if (!empty($search)) {
    // Tìm theo Mã đơn hàng, Tên khách hàng hoặc Số điện thoại
    $where_clause = " WHERE o.id LIKE '%$search%' 
                      OR o.customer_name LIKE '%$search%' 
                      OR o.customer_phone LIKE '%$search%' ";
}

// 2. Câu lệnh SQL cập nhật có thêm WHERE để lọc
$sql = "SELECT o.id, o.customer_name, o.customer_phone, o.total_amount, o.created_at, o.status,
               GROUP_CONCAT(
                   CONCAT('• ', p.name, ' (', FORMAT(oi.price_at_purchase, 0), 'đ x ', oi.quantity, ')') 
                   SEPARATOR '<br>'
               ) as list_items
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        $where_clause
        GROUP BY o.id
        ORDER BY o.id DESC";

$result = $conn->query($sql);
?>

<style>
    .table thead th {
        vertical-align: middle;
        white-space: nowrap;
        background-color: #212529;
        color: white;
    }
    .col-id { width: 100px; }
    .col-cust { width: 200px; }
    .product-list-item { line-height: 1.6; font-size: 0.85rem; }
    .text-nowrap-custom { white-space: nowrap; }
    /* Style cho thanh tìm kiếm */
    .search-container .input-group {
        border-radius: 50px;
        overflow: hidden;
    }
    .search-container .form-control:focus {
        box-shadow: none;
        border-color: #dee2e6;
    }
</style>

<div class="container py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-7 col-lg-6 search-container">
            <form action="" method="GET" class="d-flex">
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" 
                           placeholder="Tìm tên khách, SĐT hoặc mã đơn..." 
                           value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-primary px-4 fw-bold" type="submit">Tìm kiếm</button>
                    <?php if(!empty($search)): ?>
                        <a href="?" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <div class="col-md-5 col-lg-6 text-md-end mt-3 mt-md-0">
            <a href="create_order.php" class="btn btn-success shadow-sm fw-bold px-4">
                <i class="fas fa-plus-circle me-1"></i> Tạo đơn mới
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 px-4 col-id">Mã ĐH</th>
                        <th class="col-cust">Thông tin khách</th>
                        <th>Sản phẩm đã mua (Giá x SL)</th>
                        <th class="text-end" style="width: 150px;">Tổng tiền</th>
                        <th class="text-center" style="width: 150px;">Thời gian</th>
                        <th class="text-center" style="width: 120px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="px-4"><span class="badge bg-primary fs-6">#<?= $row['id'] ?></span></td>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($row['customer_name']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($row['customer_phone']) ?></div>
                            </td>
                            <td><div class="product-list-item"><?= $row['list_items'] ?></div></td>
                            <td class="text-end fw-bold text-danger"><?= number_format($row['total_amount']) ?> đ</td>
                            <td class="text-center">
                                <div class="small fw-bold"><?= date('d/m/Y', strtotime($row['created_at'])) ?></div>
                                <div class="small text-muted"><?= date('H:i', strtotime($row['created_at'])) ?></div>
                            </td>
                            <td class="text-center">
                                <a href="export_invoice.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary px-3 text-nowrap">
                                    <i class="fas fa-print"></i> In HD
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                                Không tìm thấy đơn hàng nào khớp với yêu cầu.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
