<?php 
include 'db.php'; 
include 'header.php'; 

$sql = "SELECT p.id, p.name, p.sku, s.quantity, p.min_stock, p.unit 
        FROM products p 
        JOIN stocks s ON p.id = s.product_id";
$result = $conn->query($sql);
?>

<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-warehouse me-2 text-primary"></i>Quản lý tồn kho</h2>
    </div>

    <div class="row">
        <?php while($row = $result->fetch_assoc()): 
            $is_low = $row['quantity'] <= $row['min_stock']; 
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 <?= $is_low ? 'border-start border-danger border-4' : 'border-start border-success border-4' ?>">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <code class="text-primary fw-bold small"><?= $row['sku'] ?></code>
                            <h5 class="card-title mb-0 mt-1 fw-bold"><?= $row['name'] ?></h5>
                        </div>
                        <span class="badge rounded-pill <?= $is_low ? 'bg-danger' : 'bg-success' ?>">
                            <?= $is_low ? 'Cần nhập' : 'An toàn' ?>
                        </span>
                    </div>
                    
                    <div class="text-center py-3 my-3 bg-light rounded">
                        <div class="display-5 fw-bold <?= $is_low ? 'text-danger' : 'text-dark' ?>">
                            <?= number_format($row['quantity']) ?>
                        </div>
                        <div class="text-muted text-uppercase small fw-bold"><?= $row['unit'] ?></div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="small text-muted">Ngưỡng tối thiểu:</span>
                        <span class="badge bg-light text-dark border"><?= $row['min_stock'] ?> <?= $row['unit'] ?></span>
                    </div>

                    <a href="inventory_in.php?id=<?= $row['id'] ?>" class="btn <?= $is_low ? 'btn-danger' : 'btn-outline-primary' ?> w-100 fw-bold shadow-sm">
                        <i class="fas fa-plus-circle me-1"></i> Nhập thêm hàng
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>