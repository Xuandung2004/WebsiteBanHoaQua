<?php
session_start();
// Kiểm tra đăng nhập
if (!isset($_SESSION['nd_id'])) {
    echo "
    <script type='text/javascript'>
        alert('Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.');
        window.location.href = '../admin/dangnhap.php';
    </script>";
    exit;
}
// Lấy ra session['nd_id'] tạo giỏ hàng
$idnd = $_SESSION['nd_id']; 
if (!isset($_SESSION['cart'][$idnd])) {
    $_SESSION['cart'][$idnd] = [];
}
// Kiểm tra giá trị được gửi lên bằng phương thức GET
if (isset($_GET['id']) && isset($_GET['ten']) && isset($_GET['giaban'])) {
    $id = $_GET['id'];
    $ten = $_GET['ten'];
    $giaban = $_GET['giaban'];
}
// Thêm hàng vào giỏ khi có và chưa có trong giỏ
if (isset($_SESSION['cart'][$idnd][$id])) {
    // Tăng 1 khi có trong giỏ
    $_SESSION['cart'][$idnd][$id]['soluong']++;
} else {
    // Thêm vào với số lượng là 1 khi chưa có trong giỏ (mảng kết hợp)
    $_SESSION['cart'][$idnd][$id] = ['ten' => $ten,'soluong' => 1,'giaban' => $giaban
    ];
}
header("Location: shop.php");
?>
