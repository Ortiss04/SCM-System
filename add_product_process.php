<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sku = $_POST['sku'];
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $unit = $_POST['unit'];
    $price = $_POST['price'];
    $min_stock = $_POST['min_stock'];

    // 1. Chèn vào bảng products
    $sql_product = "INSERT INTO products (sku, name, category_id, price, unit, min_stock) 
                    VALUES ('$sku', '$name', '$category_id', '$price', '$unit', '$min_stock')";

    if ($conn->query($sql_product) === TRUE) {
        $product_id = $conn->insert_id; // Lấy ID của sản phẩm vừa tạo

        // 2. Khởi tạo tồn kho bằng 0 cho sản phẩm này trong bảng stocks
        $conn->query("INSERT INTO stocks (product_id, quantity) VALUES ('$product_id', 0)");

        header("Location: products.php?status=success");
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>