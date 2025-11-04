<?php
include "../connect/connect.php";
$id=$_POST['id'];
$ten=$_POST['ten'];
$taikhoan=$_POST['taikhoan'];
$matkhau=$_POST['matkhau'];
$sql="UPDATE nguoidung SET ten='$ten', taikhoan='$taikhoan', matkhau='$matkhau' WHERE id='$id'";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: listnguoidung.php");
?>