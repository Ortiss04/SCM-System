<?php 
include 'db.php'; 
include 'header.php'; 

// Thiết lập múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Lấy giá trị lọc từ URL
$filter_type = $_GET['type'] ?? '';

// Xây dựng câu lệnh SQL có điều kiện lọc
$sql = "SELECT t.*, p.name as product_name, p.sku, a.fullname as admin_name 
        FROM inventory_transactions t 
        JOIN products p ON t.product_id = p.id 
        LEFT JOIN admins a ON t.admin_id = a.id";

if ($filter_type == 'IN' || $filter_type == 'OUT') {
    $sql .= " WHERE t.type = '$filter_type'";
}

$sql .= " ORDER BY t.created_at DESC";
$result = $conn->query($sql);
?>

<style>
/* CSS Dành cho hiển thị trên trình duyệt */
.container { max-width: 1100px; }

/* CSS DÀNH RIÊNG CHO KHI IN */
@media print {
    /* 1. Xóa bỏ tiêu đề, ngày tháng và link website của trình duyệt */
    @page { 
        margin: 0; /* Xóa lề mặc định để mất link website */
    }
    
    body { 
        margin: 1.5cm; /* Tạo lề mới cho nội dung không bị dính mép giấy */
        background: #fff !important;
    }

    /* 2. Ẩn các thành phần không cần thiết */
    header, footer, .navbar, .no-print, form, .btn, .badge, .fas { 
        display: none !important; 
    }

    /* 3. Định dạng lại bảng khi in */
    .card { border: none !important; box-shadow: none !important; }
    .table { width: 100% !important; border-collapse: collapse !important; }
    .table th, .table td { 
        border: 1px solid #333 !important; 
        color: #000 !important;
        padding: 10px !important;
    }
    .text-success, .text-danger { color: #000 !important; } /* In đen trắng rõ nét */
}
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h2 class="fw-bold"><i class="fas fa-history me-2 text-primary"></i>Lịch sử biến động kho</h2>
        
        <div class="d-flex gap-2">
            <button onclick="exportToExcel()" class="btn btn-outline-success">
                <i class="fas fa-file-excel me-1"></i> Xuất Excel
            </button>
            <button onclick="window.print()" class="btn btn-outline-secondary">
                <i class="fas fa-print me-1"></i> In báo cáo
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4 no-print">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-center">
                <div class="col-auto">
                    <label class="fw-bold">Loại giao dịch:</label>
                </div>
                <div class="col-auto">
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Tất cả --</option>
                        <option value="IN" <?= $filter_type == 'IN' ? 'selected' : '' ?>>Nhập hàng (IN)</option>
                        <option value="OUT" <?= $filter_type == 'OUT' ? 'selected' : '' ?>>Xuất hàng (OUT)</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="inventoryTable">
                <thead class="table-dark">
                    <tr>
                        <th>Thời gian</th>
                        <th>Sản phẩm</th>
                        <th>Loại</th>
                        <th>Số lượng</th>
                        <th>Người thực hiện</th>
                        <th class="no-print">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="small fw-bold">
                                <?= date('d/m/Y H:i:s', strtotime($row['created_at'])) ?>
                            </td>
                            <td>
                                <strong><?= $row['product_name'] ?></strong><br>
                                <small class="text-muted">SKU: <?= $row['sku'] ?></small>
                            </td>
                            <td>
                                <?= $row['type'] == 'IN' ? 'NHẬP' : 'XUẤT' ?>
                            </td>
                            <td class="fw-bold <?= $row['type'] == 'IN' ? 'text-success' : 'text-danger' ?>">
                                <?= $row['type'] == 'IN' ? '+' : '-' ?> <?= number_format($row['quantity']) ?>
                            </td>
                            <td><?= $row['admin_name'] ?? 'Hệ thống' ?></td>
                            <td class="no-print">
                                <button onclick="printInvoice(<?= htmlspecialchars(json_encode($row)) ?>)" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-file-invoice"></i> In phiếu
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center p-4">Chưa có giao dịch nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
// 1. Hàm Xuất Excel
function exportToExcel() {
    const table = document.getElementById("inventoryTable");
    const wb = XLSX.utils.table_to_book(table, {sheet: "LichSuKho"});
    XLSX.writeFile(wb, "LichSuBienDongKho.xlsx");
}

// 2. Hàm In Phiếu (Hóa đơn lẻ) - Đã xóa link web và thông tin thừa
function printInvoice(data) {
    const typeText = data.type === 'IN' ? 'PHIẾU NHẬP KHO' : 'PHIẾU XUẤT KHO';
    const printWindow = window.open('', '', 'height=700,width=900');
    
    printWindow.document.write(`
        <html>
        <head>
            <title>In phieu</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                @page { margin: 0; } /* Xóa link website ở đầu/cuối trang */
                body { margin: 2cm; font-family: 'Arial', sans-serif; }
                .invoice-header { text-align: center; margin-bottom: 40px; }
                .table th { background-color: #f8f9fa !important; }
                .footer-sign { margin-top: 60px; }
            </style>
        </head>
        <body>
            <div class="invoice-header">
                <h1 class="fw-bold">${typeText}</h1>
                <p>Mã phiếu: #TR-${data.id} | Ngày: ${new Date(data.created_at).toLocaleString('vi-VN')}</p>
            </div>
            
            <table class="table table-bordered">
                <tr><th width="30%">Sản phẩm</th><td><strong>${data.product_name}</strong></td></tr>
                <tr><th>Mã SKU</th><td>${data.sku}</td></tr>
                <tr><th>Số lượng</th><td><h3>${data.type === 'IN' ? '+' : '-'} ${data.quantity}</h3></td></tr>
                <tr><th>Người thực hiện</th><td>${data.admin_name || 'Hệ thống'}</td></tr>
                <tr><th>Lý do / Ghi chú</th><td>${data.reason || '...'}</td></tr>
            </table>

            <div class="row footer-sign text-center">
                <div class="col-6">
                    <p><strong>Người lập phiếu</strong></p>
                    <div style="margin-top: 80px;">${data.admin_name || 'Hệ thống'}</div>
                </div>
                <div class="col-6">
                    <p><strong>Người nhận/giao hàng</strong></p>
                    <div style="margin-top: 80px;">................................</div>
                </div>
            </div>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 500);
}
</script>