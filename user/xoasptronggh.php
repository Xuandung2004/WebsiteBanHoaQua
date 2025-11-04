<?php
session_start();
$id=$_GET['id'];
$idnd = $_SESSION['nd_id'];
// Xóa sản phẩm khỏi session 
unset($_SESSION['cart'][$idnd][$id]);
header("Location: giohang.php");
?>