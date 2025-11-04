<?php
include "../connect/connect.php";
$ten=$_POST['ten'];
$taikhoan=$_POST['taikhoan'];
$matkhau=$_POST['matkhau'];
$sql="INSERT INTO nguoidung (id, ten, taikhoan, matkhau)
VALUES('', '$ten', '$taikhoan', '$matkhau')";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: dangnhap.php");
?>