<?php 
include 'db.php'; 
include 'header.php'; 

// 1. THIẾT LẬP MÚI GIỜ VIỆT NAM (Quan trọng nhất)
date_default_timezone_set('Asia/Ho_Chi_Minh');

$success_order_id = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_order'])) {
    $cust_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $cust_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $product_ids = $_POST['p_ids'];
    $quantities = $_POST['p_qtys'];
    
    // Lấy ID admin từ Session
    $admin_id = $_SESSION['admin_id'];
    
    // Tạo biến thời gian theo múi giờ VN đã set ở trên
    $current_time = date('Y-m-d H:i:s');

    $conn->begin_transaction();
    try {
        $total_order_amount = 0;
        $items_to_save = [];

        foreach ($product_ids as $index => $p_id) {
            $qty = (int)$quantities[$index];
            $res = $conn->query("SELECT p.name, p.price, s.quantity FROM products p JOIN stocks s ON p.id = s.product_id WHERE p.id = $p_id");
            $product = $res->fetch_assoc();

            if ($qty > $product['quantity']) {
                throw new Exception("Sản phẩm '{$product['name']}' không đủ hàng!");
            }

            $total_order_amount += $product['price'] * $qty;
            $items_to_save[] = ['id' => $p_id, 'qty' => $qty, 'price' => $product['price']];
        }

        // 2. CHÈN ĐƠN HÀNG: Truyền trực tiếp $current_time vào cột created_at
        $sql_order = "INSERT INTO orders (customer_name, customer_phone, total_amount, status, created_at, admin_id) 
                      VALUES ('$cust_name', '$cust_phone', $total_order_amount, 'completed', '$current_time', $admin_id)";
        $conn->query($sql_order);
        $success_order_id = $conn->insert_id;

        foreach ($items_to_save as $item) {
            // 3. Lưu chi tiết và cập nhật kho
            $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES ($success_order_id, {$item['id']}, {$item['qty']}, {$item['price']})");
            $conn->query("UPDATE stocks SET quantity = quantity - {$item['qty']} WHERE product_id = {$item['id']}");
            
            // 4. GHI LỊCH SỬ KHO: Cần thêm cột created_at và truyền biến $current_time vào
            // Nếu bạn không truyền $current_time, database sẽ tự lấy giờ mặc định của Server
            $sql_history = "INSERT INTO inventory_transactions (product_id, type, quantity, reason, admin_id, created_at) 
                            VALUES ({$item['id']}, 'OUT', {$item['qty']}, 'Đơn hàng #$success_order_id', $admin_id, '$current_time')";
            $conn->query($sql_history);
        }

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Lỗi: " . $e->getMessage() . "');</script>";
    }
}
// ... phần code bên dưới giữ nguyên

// Lấy danh sách sản phẩm để hiển thị trong Select
$products = $conn->query("SELECT p.id, p.name, p.sku, p.price, s.quantity FROM products p JOIN stocks s ON p.id = s.product_id WHERE s.quantity > 0");
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-4">
    <?php if ($success_order_id > 0): ?>
    <script>
        Swal.fire({
            title: 'Tạo đơn thành công!',
            text: 'Mã đơn hàng: #<?= $success_order_id ?>',
            icon: 'success',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-print"></i> In hóa đơn',
            cancelButtonText: 'Xem danh sách',
            confirmButtonColor: '#198754'
        }).then((result) => {
            if (result.isConfirmed) {
                window.open('export_invoice.php?id=<?= $success_order_id ?>', '_blank');
                window.location.href = 'orders.php';
            } else {
                window.location.href = 'orders.php';
            }
        });
    </script>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Thêm sản phẩm</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Chọn sản phẩm</label>
                        <select id="p_select" class="form-select mb-3">
                            <option value="">-- Chọn sản phẩm --</option>
                            <?php while($p = $products->fetch_assoc()): ?>
                                <option value="<?= $p['id'] ?>" data-name="<?= $p['name'] ?>" data-price="<?= $p['price'] ?>" data-stock="<?= $p['quantity'] ?>">
                                    <?= $p['name'] ?> (Kho: <?= $p['quantity'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số lượng mua</label>
                        <input type="number" id="p_qty_input" class="form-control" value="1" min="1">
                    </div>
                    <button type="button" onclick="addItem()" class="btn btn-primary w-100 fw-bold">Thêm vào đơn</button>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <form action="create_order.php" method="POST">
                <div class="card shadow border-0">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="mb-0">Thông tin đơn hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Khách hàng</label>
                                <input type="text" name="customer_name" class="form-control" placeholder="Tên khách hàng" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Điện thoại</label>
                                <input type="text" name="customer_phone" class="form-control" placeholder="Số điện thoại" required>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th class="text-end">Đơn giá</th>
                                        <th style="width: 100px;">SL</th>
                                        <th class="text-end">Thành tiền</th>
                                        <th class="text-center">Xóa</th>
                                    </tr>
                                </thead>
                                <tbody id="order_list"></tbody>
                            </table>
                        </div>
                        <div class="text-end border-top pt-3">
                            <h4 class="mb-3">Tổng cộng: <span id="grand_total" class="text-danger">0</span> đ</h4>
                            <button type="submit" name="confirm_order" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">XÁC NHẬN ĐẶT HÀNG</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Giữ nguyên các hàm Javascript của bạn (addItem, validateQty, updateTotal)
function addItem() {
    const select = document.getElementById('p_select');
    const qtyInputPre = document.getElementById('p_qty_input');
    const opt = select.options[select.selectedIndex];
    if (!opt.value) return;

    const id = opt.value, 
          name = opt.getAttribute('data-name'), 
          price = parseInt(opt.getAttribute('data-price')), 
          stock = parseInt(opt.getAttribute('data-stock')), 
          initialQty = parseInt(qtyInputPre.value);

    if (initialQty > stock) { Swal.fire('Vượt tồn kho', 'Chỉ còn: ' + stock, 'error'); return; }
    if (document.querySelector(`input[name="p_ids[]"][value="${id}"]`)) { Swal.fire('Chú ý', 'Đã có trong danh sách!', 'warning'); return; }

    const row = document.createElement('tr');
    row.innerHTML = `
        <td><span class="fw-bold">${name}</span><input type="hidden" name="p_ids[]" value="${id}"></td>
        <td class="text-end">${price.toLocaleString()} đ</td>
        <td><input type="number" name="p_qtys[]" value="${initialQty}" min="1" class="form-control qty-input" data-price="${price}" data-stock="${stock}" onchange="validateQty(this)"></td>
        <td class="text-end fw-bold item-subtotal">${(price * initialQty).toLocaleString()} đ</td>
        <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="this.closest('tr').remove(); updateTotal();"><i class="fas fa-trash-alt"></i></button></td>
    `;
    document.getElementById('order_list').appendChild(row);
    updateTotal();
    qtyInputPre.value = 1;
}

function validateQty(input) {
    const stock = parseInt(input.getAttribute('data-stock')), val = parseInt(input.value);
    if (val > stock) { Swal.fire('Vượt tồn kho', 'Tối đa: ' + stock, 'error'); input.value = stock; }
    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('#order_list tr').forEach(row => {
        const qty = parseInt(row.querySelector('.qty-input').value), 
              price = parseInt(row.querySelector('.qty-input').getAttribute('data-price'));
        const sub = qty * price;
        row.querySelector('.item-subtotal').innerText = sub.toLocaleString() + " đ";
        total += sub;
    });
    document.getElementById('grand_total').innerText = total.toLocaleString();
}
</script>