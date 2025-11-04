<?php
// Xóa session khi đăng xuất
session_start();
unset($_SESSION['nguoidung']);
unset($_SESSION['nd_id']);
header("Location: ../admin/dangnhap.php");
?>