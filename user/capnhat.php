<?php
// Cập nhật số lượng của 1 sản phẩm trong giỏ hàng khi nhấn Y để đồng ý cập nhật
session_start();
$idnd=$_SESSION['nd_id'];
$id=$_GET['id'];
$soluong=$_POST['soluongnew'];
if (isset($_SESSION['cart'][$idnd])) {
$cart = $_SESSION['cart'][$idnd];
$cart[$id]['soluong'] = $soluong> 0 ? $soluong: 1;
$_SESSION['cart'][$idnd] = $cart;
}
header("Location: giohang.php");
?>