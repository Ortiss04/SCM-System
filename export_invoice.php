<?php 
// 1. Kết nối cơ sở dữ liệu qua file db.php
include 'db.php'; 

// 2. Thiết lập múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

// 3. Lấy ID đơn hàng từ URL
if (!isset($_GET['id'])) {
    die("Không tìm thấy mã đơn hàng.");
}
$id = intval($_GET['id']);

// 4. Truy vấn lấy thông tin đơn hàng và tên Admin xử lý
$order_query = "SELECT o.*, a.fullname as admin_name 
                FROM orders o 
                LEFT JOIN admins a ON o.admin_id = a.id 
                WHERE o.id = $id";
$order_res = $conn->query($order_query);

if ($order_res->num_rows == 0) {
    die("Đơn hàng không tồn tại.");
}
$order = $order_res->fetch_assoc();

// 5. Truy vấn chi tiết các sản phẩm trong đơn hàng
$items_query = "SELECT oi.*, p.name, p.unit 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = $id";
$items = $conn->query($items_query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>In Hóa Đơn #<?= $id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: #fff; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 20px;
        }
        .invoice-box { 
            max-width: 800px; 
            margin: auto; 
            padding: 10px;
        }
        
        /* CSS QUAN TRỌNG: ẨN NGÀY GIỜ, TIÊU ĐỀ, URL KHI IN */
        @page {
            size: auto;   /* Tự động điều chỉnh khổ giấy */
            margin: 0;    /* Xóa bỏ lề mặc định của trình duyệt để ẩn header/footer của trình duyệt */
        }
        
        @media print {
            body { 
                margin: 1.5cm; /* Tạo lề nội dung thực tế khi in */
                padding: 0;
            }
            .no-print { display: none; }
            .invoice-box { box-shadow: none; border: none; width: 100%; }
        }

        .table-dark {
            background-color: #343a40 !important;
            color: #fff !important;
        }
        .signature-section { margin-top: 40px; }
    </style>
</head>
<body onload="window.print()">

    <div class="invoice-box">
        <div class="row mb-4 mt-2">
            <div class="col-12">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td style="width: 130px;"><strong>Khách hàng:</strong></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td class="text-end"><strong>Mã ĐH:</strong> #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Điện thoại:</strong></td>
                        <td><?= htmlspecialchars($order['customer_phone']) ?></td>
                        <td class="text-end"><strong>Ngày:</strong> <?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <table class="table table-bordered align-middle">
            <thead class="text-center" style="background-color: #eee;">
                <tr>
                    <th style="width: 50px;">STT</th>
                    <th>Tên sản phẩm</th>
                    <th>ĐVT</th>
                    <th style="width: 80px;">SL</th>
                    <th class="text-end">Đơn giá</th>
                    <th class="text-end">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $stt = 1;
                while($item = $items->fetch_assoc()): 
                    $subtotal = $item['quantity'] * $item['price_at_purchase'];
                ?>
                <tr>
                    <td class="text-center"><?= $stt++ ?></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($item['unit']) ?></td>
                    <td class="text-center"><?= $item['quantity'] ?></td>
                    <td class="text-end"><?= number_format($item['price_at_purchase'], 0, ',', '.') ?></td>
                    <td class="text-end fw-bold"><?= number_format($subtotal, 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end fs-6">TỔNG THANH TOÁN:</th>
                    <th class="text-end text-danger fs-5"><?= number_format($order['total_amount'], 0, ',', '.') ?> đ</th>
                </tr>
            </tfoot>
        </table>

        <div class="row signature-section">
            <div class="col-6 text-center">
                <div class="fw-bold">Khách hàng</div>
                <div class="small text-muted mb-5">(Ký tên)</div>
            </div>
            <div class="col-6 text-center">
                <div class="fw-bold">Người lập hóa đơn</div>
                <div class="small text-muted mb-5">(Ký tên)</div>
                <div class="mt-4 fw-bold text-uppercase">
                    <?= !empty($order['admin_name']) ? htmlspecialchars($order['admin_name']) : '..........................' ?>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5 no-print">
        <hr>
        <button onclick="window.print()" class="btn btn-primary px-5 py-2">IN LẠI HÓA ĐƠN</button>
        <button onclick="window.close()" class="btn btn-outline-secondary px-4 py-2">ĐÓNG TRANG</button>
    </div>

</body>
</html>