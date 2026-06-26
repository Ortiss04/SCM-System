<?php 
include 'db.php'; 
include 'header.php'; 

// Lấy ID danh mục từ URL để lọc
$category_filter = $_GET['category_id'] ?? '';
$search_filter = $_GET['search'] ?? '';

// Truy vấn lấy danh sách danh mục để đổ vào bộ lọc
$categories_res = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

// Xây dựng câu lệnh SQL lấy sản phẩm kèm lọc
$sql = "SELECT p.*, c.category_name, s.quantity 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN stocks s ON p.id = s.product_id WHERE 1=1";

if (!empty($category_filter)) {
    $sql .= " AND p.category_id = " . intval($category_filter);
}
if (!empty($search_filter)) {
    $sql .= " AND (p.name LIKE '%" . $conn->real_escape_string($search_filter) . "%' OR p.sku LIKE '%" . $conn->real_escape_string($search_filter) . "%')";
}

$sql .= " ORDER BY p.id DESC";
$result = $conn->query($sql);
?>

<style>
    :root {
        --primary-color: #6366f1; /* Indigo hiện đại */
        --bg-light: #f3f4f6;
    }
    body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; }
    
    /* Thanh công cụ phía trên */
    .toolbar-section {
        background: white;
        border-radius: 16px;
        padding: 15px 25px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .filter-select {
        border: 2px solid #e5e7eb !important;
        border-radius: 10px !important;
        background-color: #f9fafb !important;
        font-weight: 500;
        transition: all 0.2s;
        min-width: 220px;
    }

    .filter-select:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
    }

    /* Bảng sản phẩm */
    .table-card { border-radius: 16px; overflow: hidden; border: none; }
    
    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Màu sắc danh mục */
    .cat-badge {
        background: linear-gradient(135deg, #818cf8 0%, #6366f1 100%);
        color: white;
        font-weight: 500;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        box-shadow: 0 2px 4px rgba(99, 102, 241, 0.2);
    }

    .sku-label {
        font-family: 'Monaco', monospace;
        font-size: 0.8rem;
        color: #475569;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 5px;
    }

    .btn-add-new {
        background-color: var(--primary-color);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-add-new:hover {
        background-color: #4f46e5;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }
</style>

<div class="container py-4">
    <div class="toolbar-section shadow-sm">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-auto">
                <div class="d-flex align-items-center">
                    <i class="fas fa-filter text-muted me-2"></i>
                    <select name="category_id" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="">Tất cả</option>
                        <?php while($cat = $categories_res->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>" <?= $category_filter == $cat['id'] ? 'selected' : '' ?>>
                                <?= $cat['category_name'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <div class="col">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="Tìm tên hoặc mã SKU..." value="<?= htmlspecialchars($search_filter) ?>">
                </div>
            </div>

            <div class="col-auto">
                <a href="add_product.php" class="btn btn-primary btn-add-new shadow-sm">
                    <i class="fas fa-plus me-2"></i>Thêm sản phẩm
                </a>
            </div>
        </form>
    </div>

    <div class="card table-card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Thông tin sản phẩm</th>
                        <th>Mã SKU</th>
                        <th>Loại hàng</th>
                        <th>Giá niêm yết</th>
                        <th>Tồn kho</th>
                        <th>Đơn vị</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark mb-0" style="font-size: 0.95rem;"><?= $row['name'] ?></div>
                                <span class="text-muted" style="font-size: 0.75rem;">ID: #<?= $row['id'] ?></span>
                            </td>
                            <td><span class="sku-label"><?= $row['sku'] ?></span></td>
                            <td>
                                <span class="cat-badge">
                                    <?= $row['category_name'] ?? 'Phổ thông' ?>
                                </span>
                            </td>
                            <td class="fw-bold text-dark"><?= number_format($row['price']) ?> đ</td>
                            <td>
                                <?php if($row['quantity'] <= $row['min_stock']): ?>
                                    <div class="d-flex flex-column">
                                        <span class="text-danger fw-bold"><i class="fas fa-arrow-down me-1"></i><?= $row['quantity'] ?></span>
                                        <span class="text-danger" style="font-size: 0.65rem; font-weight: 600;">CẦN NHẬP THÊM</span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-success fw-bold"><?= $row['quantity'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small fw-bold"><?= $row['unit'] ?></td>
                            <td class="text-center">
                                <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning border-0 px-3" title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png" width="60" class="mb-3 opacity-25">
                                <p class="text-muted small">Không tìm thấy sản phẩm nào khớp với yêu cầu.</p>
                                <a href="products.php" class="btn btn-sm btn-link text-decoration-none">Hiển thị tất cả</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>