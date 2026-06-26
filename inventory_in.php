<?php 
include 'db.php'; 
include 'header.php'; 

// 1. THIẾT LẬP MÚI GIỜ VIỆT NAM
date_default_timezone_set('Asia/Ho_Chi_Minh');

// 2. LẤY THÔNG TIN SẢN PHẨM TỪ URL
if (!isset($_GET['id'])) {
    die("<div class='container mt-5 alert alert-warning'>Vui lòng chọn sản phẩm từ trang Kho hàng.</div>");
}

$p_id = (int)$_GET['id'];
$product = $conn->query("SELECT name, sku FROM products WHERE id = $p_id")->fetch_assoc();

if (!$product) {
    die("<div class='container mt-5 alert alert-danger'>Sản phẩm không tồn tại.</div>");
}

$message = "";

// 3. XỬ LÝ KHI SUBMIT FORM
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_submit'])) {
    $qty = (int)$_POST['quantity'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $current_time = date('Y-m-d H:i:s');
    
    // LẤY ADMIN_ID TỪ SESSION (Đã khởi tạo ở header.php)
    $admin_id = $_SESSION['admin_id'];

    $conn->begin_transaction();
    try {
        // Cộng số lượng vào bảng stocks
        $conn->query("UPDATE stocks SET quantity = quantity + $qty WHERE product_id = $p_id");

        // Lưu vào lịch sử giao dịch (BỔ SUNG admin_id và created_at)
        $sql_log = "INSERT INTO inventory_transactions (product_id, type, quantity, reason, admin_id, created_at) 
                    VALUES ($p_id, 'IN', $qty, '$reason', $admin_id, '$current_time')";
        
        if ($conn->query($sql_log)) {
            $conn->commit();
            $message = "<div class='alert alert-success shadow-sm'>
                            <i class='fas fa-check-circle'></i> Đã nhập thêm $qty sản phẩm vào kho thành công!
                        </div>";
        }
    } catch (Exception $e) {
        $conn->rollback();
        $message = "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <?= $message ?>

            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold text-center">XÁC NHẬN NHẬP HÀNG</h5>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mb-4">
                        <small class="text-muted d-block text-uppercase">Sản phẩm đang chọn</small>
                        <h3 class="fw-bold text-primary mb-1"><?= $product['name'] ?></h3>
                        <code class="bg-light px-2 py-1 rounded"><?= $product['sku'] ?></code>
                    </div>

                    <form action="" method="POST">
                        <div class="mb-3 text-start">
                            <label class="form-label fw-bold">Số lượng nhập thêm</label>
                            <div class="input-group input-group-lg">
                                <input type="number" name="quantity" class="form-control text-center" min="1" placeholder="0" required autofocus>
                                <span class="input-group-text">Sản phẩm</span>
                            </div>
                        </div>

                        <div class="mb-4 text-start">
                            <label class="form-label fw-bold">Ghi chú / Lý do</label>
                            <textarea name="reason" class="form-control" rows="2" placeholder="Nhập tên nhà cung cấp hoặc lý do nhập..."></textarea>
                        </div>

                        <button type="submit" name="btn_submit" class="btn btn-primary btn-lg w-100 fw-bold shadow">
                            HOÀN TẤT NHẬP KHO
                        </button>
                        
                        <div class="mt-4">
                            <a href="inventory.php" class="text-decoration-none text-muted">
                                <i class="fas fa-chevron-left me-1"></i> Quay lại kho hàng
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>