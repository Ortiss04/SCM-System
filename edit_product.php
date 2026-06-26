<?php 
include 'db.php'; 
include 'header.php'; 

// 1. XỬ LÝ LƯU DỮ LIỆU (Khi nhấn nút Cập nhật)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $sku = mysqli_real_escape_string($conn, $_POST['sku']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);
    $min_stock = $_POST['min_stock'];

    $sql_update = "UPDATE products SET 
            sku = '$sku', 
            name = '$name', 
            category_id = '$category_id', 
            price = '$price', 
            unit = '$unit', 
            min_stock = '$min_stock' 
            WHERE id = $id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<div class='container'><div class='alert alert-success'>Cập nhật thành công! Đang quay lại...</div></div>";
        echo "<script>setTimeout(() => { window.location.href = 'products.php'; }, 1500);</script>";
    } else {
        echo "<div class='alert alert-danger'>Lỗi: " . $conn->error . "</div>";
    }
}

// 2. LẤY DỮ LIỆU CŨ ĐỂ HIỂN THỊ (Dựa vào ID trên thanh địa chỉ)
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$product_query = $conn->query("SELECT * FROM products WHERE id = $id");
if($product_query->num_rows == 0) {
    die("<div class='container'><h3>Không tìm thấy sản phẩm!</h3></div>");
}
$product = $product_query->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-dark"><i class="fas fa-edit me-2"></i>Chỉnh sửa sản phẩm</h4>
                    <span class="badge bg-dark">ID: <?= $product['id'] ?></span>
                </div>
                <div class="card-body p-4">
                    <form action="edit_product.php?id=<?= $id ?>" method="POST">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Mã SKU</label>
                                <input type="text" name="sku" class="form-control" value="<?= $product['sku'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tên sản phẩm</label>
                                <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Danh mục</label>
                                <select name="category_id" class="form-select">
                                    <?php while($cat = $categories->fetch_assoc()): ?>
                                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                            <?= $cat['category_name'] ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Giá bán (đ)</label>
                                <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Đơn vị</label>
                                <input type="text" name="unit" class="form-control" value="<?= $product['unit'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ngưỡng tồn tối thiểu</label>
                                <input type="number" name="min_stock" class="form-control" value="<?= $product['min_stock'] ?>" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="products.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-warning px-4 fw-bold">
                                <i class="fas fa-save me-1"></i> Cập nhật thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>