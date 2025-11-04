<?php
include "../connect/connect.php";
$id=$_POST['id'];
$ten=$_POST['ten'];
$trangthai=$_POST['trangthai'];
$slug=$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $ten)));
$sql="UPDATE thuonghieu SET name='$ten', slug='$slug', status='$trangthai' WHERE id='$id'";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: listthuonghieu.php");
?>